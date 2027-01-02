<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 36px;
        }

        body {
            color: #222;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 12px;
        }

        h1 {
            color: #173b67;
            font-size: 22px;
            margin: 0 0 8px;
        }

        .brand {
            color: #173b67;
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 28px;
        }

        .receipt-number {
            color: #555;
            font-size: 14px;
            margin: 0 0 28px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #c9cdd2;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #e8edf3;
            color: #173b67;
            width: 35%;
        }
    </style>
</head>
<body>
    @php
        $person = $payment->enrollment ?? $payment->registration;
        $code = $payment->enrollment?->enrollmentCode ?? $payment->registration?->studentId ?? '—';
        $amount =
            $payment->amount === null
                ? '—'
                : number_format((float) $payment->amount, 2, ',', '.') . ' Kz';
        $paymentDate = $payment->paidAt ?? $payment->created_at;
    @endphp

    <p class="brand">SGSchool</p>
    <h1>Recibo de Pagamento</h1>
    <p class="receipt-number">{{ $receiptNumber }}</p>

    <table>
        <tbody>
            <tr>
                <th>Nome</th>
                <td>{{ $person?->fullName ?? '—' }}</td>
            </tr>
            <tr>
                <th>Código</th>
                <td>{{ $code }}</td>
            </tr>
            <tr>
                <th>Tipo de pagamento</th>
                <td>{{ $payment->type ?? \App\Models\Payment::TYPE_INSCRIPTION }}</td>
            </tr>
            <tr>
                <th>Método de pagamento</th>
                <td>{{ filled($payment->method) ? $payment->method : '—' }}</td>
            </tr>
            <tr>
                <th>Valor</th>
                <td>{{ $amount }}</td>
            </tr>
            <tr>
                <th>Data</th>
                <td>{{ $paymentDate?->format('d/m/Y') ?? '—' }}</td>
            </tr>
            @if ($payment->type === \App\Models\Payment::TYPE_TUITION)
                <tr>
                    <th>Mês da propina</th>
                    <td>{{ $payment->paymentMonthLabel() ?? '—' }}</td>
                </tr>
                <tr>
                    <th>Ano lectivo</th>
                    <td>{{ $payment->academicYear?->designation ?? '—' }}</td>
                </tr>
            @endif
        </tbody>
    </table>
</body>
</html>
