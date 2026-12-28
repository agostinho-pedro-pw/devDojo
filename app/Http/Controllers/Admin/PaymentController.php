<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    // Lista inscrições com pagamento confirmado.
    public function index(): View
    {
        $enrollments = Enrollment::with(['course', 'payment'])
            ->whereHas('payment', function ($paymentQuery) {
                $paymentQuery->where('status', 'pago');
            })
            ->latest('id')
            ->paginate(7)
            ->withQueryString();

        return view('admin.payments.index', compact('enrollments'));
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
