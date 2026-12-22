<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    // Lista inscrições e filtra pelo estado do pagamento.
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['nullable', Rule::in(['naoPago', 'pago'])],
        ]);
        $status = $validated['status'] ?? '';

        $enrollments = Enrollment::with(['course', 'payment'])
            ->when($status, function ($query) use ($status) {
                $query->whereHas('payment', function ($paymentQuery) use ($status) {
                    $paymentQuery->where('status', $status);
                });
            })
            ->latest('id')
            ->paginate(7)
            ->withQueryString();

        return view('admin.payments.index', compact('enrollments', 'status'));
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

        return back()->with('success', 'Pagamento aceite com sucesso.');
    }
}
