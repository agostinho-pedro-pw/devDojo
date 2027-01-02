<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'course_id' => ['nullable', 'integer', Rule::exists('courses', 'id')],
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $courseId = (string) ($filters['course_id'] ?? '');
        $search = trim($filters['search'] ?? '');
        $payments = $this->paymentsQuery($courseId, $search)
            ->paginate(10)
            ->withQueryString();

        return view('admin.payments.index', [
            'payments' => $payments,
            'courses' => Course::query()->orderBy('courseName')->get(),
            'courseId' => $courseId,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        $types = config('payments.types');
        $filters = $request->validate([
            'type' => ['nullable', 'string', Rule::in(array_keys($types))],
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $type = $filters['type'] ?? Payment::TYPE_INSCRIPTION;
        $search = trim($filters['search'] ?? '');
        $targets = collect();

        if ($search !== '' && $type === Payment::TYPE_INSCRIPTION) {
            $targets = Enrollment::query()
                ->with('payment')
                ->whereDoesntHave('payment', fn (Builder $query) => $query->where('status', 'pago'))
                ->where(function (Builder $query) use ($search): void {
                    $query->where('enrollmentCode', 'like', "%{$search}%")
                        ->orWhere('fullName', 'like', "%{$search}%")
                        ->orWhere('idCard', 'like', "%{$search}%");
                })
                ->orderBy('fullName')
                ->limit(50)
                ->get();
        } elseif ($search !== '') {
            $targets = Registration::query()
                ->with('academicYear')
                ->where(function (Builder $query) use ($search): void {
                    $query->where('studentId', 'like', "%{$search}%")
                        ->orWhere('fullName', 'like', "%{$search}%")
                        ->orWhere('idCard', 'like', "%{$search}%");
                })
                ->orderBy('fullName')
                ->limit(50)
                ->get();
        }

        return view('admin.payments.create', [
            'types' => $types,
            'methods' => config('payments.methods'),
            'type' => $type,
            'search' => $search,
            'targets' => $targets,
            'months' => config('payments.months'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $types = config('payments.types');
        $type = (string) $request->input('type');
        $isInscription = $type === Payment::TYPE_INSCRIPTION;
        $validated = $request->validate([
            'type' => ['required', 'string', Rule::in(array_keys($types))],
            'target_id' => [
                'required',
                'integer',
                Rule::exists($isInscription ? 'enrollments' : 'registrations', 'id'),
            ],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:999999999.99'],
            'method' => ['required', 'string', Rule::in(config('payments.methods'))],
            'paidAt' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'month' => [
                Rule::requiredIf($type === Payment::TYPE_TUITION),
                'nullable',
                'integer',
                'between:1,12',
            ],
        ]);

        $payment = DB::transaction(function () use ($validated, $isInscription): Payment {
            if ($isInscription) {
                $enrollment = Enrollment::query()
                    ->lockForUpdate()
                    ->findOrFail($validated['target_id']);
                $payment = $enrollment->payment()->lockForUpdate()->first();

                if ($payment?->status === 'pago') {
                    throw ValidationException::withMessages([
                        'target_id' => 'Esta candidatura já tem a inscrição paga.',
                    ]);
                }

                $payment ??= $enrollment->payment()->make();
                $payment->fill([
                    'registration_id' => null,
                    'academic_year_id' => $enrollment->academic_year_id,
                    'type' => Payment::TYPE_INSCRIPTION,
                    'amount' => $validated['amount'],
                    'method' => $validated['method'],
                    'payment_month' => null,
                    'status' => 'pago',
                    'paidAt' => $validated['paidAt'],
                ]);
                $payment->save();

                $enrollment->update([
                    'status' => Enrollment::APPROVED_STATUS,
                ]);

                return $payment;
            }

            $registration = Registration::query()
                ->lockForUpdate()
                ->findOrFail($validated['target_id']);
            $paymentYearId = $registration->academic_year_id;

            if ($validated['type'] === Payment::TYPE_TUITION) {
                if ($paymentYearId === null) {
                    throw ValidationException::withMessages([
                        'target_id' => 'O aluno não tem ano lectivo associado para registar a propina.',
                    ]);
                }

                $duplicateTuition = $registration->payments()
                    ->where('type', Payment::TYPE_TUITION)
                    ->where('academic_year_id', $paymentYearId)
                    ->where('payment_month', $validated['month'])
                    ->exists();

                if ($duplicateTuition) {
                    throw ValidationException::withMessages([
                        'month' => 'A propina deste mês já foi registada para o aluno neste ano lectivo.',
                    ]);
                }
            }

            return $registration->payments()->create([
                'academic_year_id' => $paymentYearId,
                'type' => $validated['type'],
                'amount' => $validated['amount'],
                'method' => $validated['method'],
                'payment_month' => $validated['type'] === Payment::TYPE_TUITION
                    ? (int) $validated['month']
                    : null,
                'status' => 'pago',
                'paidAt' => $validated['paidAt'],
            ]);
        });

        return redirect()
            ->route('payments.show', $payment)
            ->with('success', 'Pagamento registado com sucesso.');
    }

    public function paymentsQuery(string $courseId, string $search): Builder
    {
        return Payment::query()
            ->with(['enrollment.course', 'registration.course', 'academicYear'])
            ->where('status', 'pago')
            ->when($courseId !== '', function (Builder $query) use ($courseId): void {
                $query->where(function (Builder $query) use ($courseId): void {
                    $query->whereHas('enrollment', function (Builder $enrollment) use ($courseId): void {
                        $enrollment->where('course_id', $courseId)
                            ->orWhere('courseId2', $courseId)
                            ->orWhere('courseId3', $courseId);
                    })->orWhereHas(
                        'registration',
                        fn (Builder $registration) => $registration->where('courseId', $courseId)
                    );
                });
            })
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereHas('enrollment', function (Builder $enrollment) use ($search): void {
                        $enrollment->where('enrollmentCode', 'like', "%{$search}%")
                            ->orWhere('fullName', 'like', "%{$search}%")
                            ->orWhere('idCard', 'like', "%{$search}%");
                    })->orWhereHas('registration', function (Builder $registration) use ($search): void {
                        $registration->where('studentId', 'like', "%{$search}%")
                            ->orWhere('fullName', 'like', "%{$search}%")
                            ->orWhere('idCard', 'like', "%{$search}%");
                    });
                });
            })
            ->latest('paidAt')
            ->latest('id');
    }

    public function show(Payment $payment): View
    {
        abort_unless($payment->status === 'pago', 404);
        $payment->load(['enrollment.course', 'registration.course', 'academicYear']);

        return view('admin.payments.show', compact('payment'));
    }

    public function receipt(Payment $payment): Response
    {
        abort_unless($payment->status === 'pago', 404);
        $payment->load([
            'enrollment.course',
            'enrollment.course2',
            'enrollment.course3',
            'registration.course',
            'academicYear',
        ]);
        $receiptNumber = $payment->receiptNumber() ?? 'REC-'.$payment->id;
        $pdf = Pdf::loadView('admin.payments.receipt', compact('payment', 'receiptNumber'))
            ->setPaper('A4', 'portrait');

        return $pdf->download($receiptNumber.'.pdf');
    }

    public function showEnrollment(Enrollment $enrollment): View
    {
        $enrollment->load(['course', 'course2', 'course3', 'payment']);

        return view('admin.payments.enrollment-show', compact('enrollment'));
    }

    public function confirmPayment(Enrollment $enrollment): RedirectResponse
    {
        $updated = DB::transaction(function () use ($enrollment): bool {
            $lockedEnrollment = Enrollment::query()->lockForUpdate()->findOrFail($enrollment->id);
            $payment = $lockedEnrollment->payment()->lockForUpdate()->first();

            if ($payment?->status === 'pago') {
                return false;
            }

            $payment ??= $lockedEnrollment->payment()->make();
            $payment->fill([
                'type' => Payment::TYPE_INSCRIPTION,
                'status' => 'pago',
                'paidAt' => now(),
            ]);
            $payment->save();

            return true;
        });

        if (! $updated) {
            return back()->with('error', 'Este pagamento já está pago ou não foi encontrado.');
        }

        return back()->with('success', 'Pagamento confirmado com sucesso.');
    }
}
