<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    // Lista inscrições com pagamento confirmado.
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'course_id' => ['nullable', 'integer', Rule::exists('courses', 'id')],
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $courseId = (string) ($filters['course_id'] ?? '');
        $search = trim($filters['search'] ?? '');

        $enrollments = $this->paymentsQuery($courseId, $search)
            ->paginate(10)
            ->withQueryString();

        return view('admin.payments.index', [
            'enrollments' => $enrollments,
            'courses' => Course::orderBy('courseName')->get(),
            'courseId' => $courseId,
            'search' => $search,
        ]);
    }

    public function paymentsQuery(string $courseId, string $search): Builder
    {
        return Enrollment::with(['course', 'payment'])
            ->whereHas('payment', function ($paymentQuery) {
                $paymentQuery->where('status', 'pago');
            })
            ->when($courseId !== '', fn ($query) => $query->where('course_id', $courseId))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('enrollmentCode', 'like', "%{$search}%")
                        ->orWhere('fullName', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('idCard', 'like', "%{$search}%")
                        ->orWhere('created_at', 'like', "%{$search}%")
                        ->orWhereHas('course', fn ($courseQuery) => $courseQuery->where(
                            'courseName',
                            'like',
                            "%{$search}%"
                        ))
                        ->orWhereHas('payment', fn ($paymentQuery) => $paymentQuery
                            ->where('status', 'like', "%{$search}%")
                            ->orWhere('id', 'like', "%{$search}%")
                        );
                });
            })
            ->latest('id');
    }

    // Mostra a inscrição e o respetivo pagamento.
    public function show(Enrollment $enrollment): View
    {
        $enrollment->load(['course', 'course2', 'course3', 'payment']);

        return view('admin.payments.show', compact('enrollment'));
    }

    // Regista a confirmação do pagamento.
    public function confirmPayment(Enrollment $enrollment): RedirectResponse
    {
        $updated = $enrollment->payment()
            ->where('status', '!=', 'pago')
            ->update([
                'status' => 'pago',
                'paidAt' => now(),
            ]);

        if ($updated !== 1) {
            return back()->with('error', 'Este pagamento já está pago ou não foi encontrado.');
        }

        return back()->with('success', 'Pagamento confirmado com sucesso.');
    }
}
