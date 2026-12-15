<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Comprovativo de inscrição</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #222;
            font-size: 14px;
        }

        h1 {
            text-align: center;
            color: #183b66;
        }

        .curso {
            border: 1px solid #ccc;
            padding: 12px;
            margin-bottom: 10px;
        }

        .aviso {
            margin-top: 20px;
            color: #666;
            font-size: 12px;
        }

        .codigo-inscricao {
            margin: 20px 0;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h1>Comprovativo de inscrição</h1>

    <p>
        <strong>Candidato:</strong>
        {{ $paymentData['candidate'] }}
    </p>

    <h3>Cursos e referências provisórias</h3>

    @foreach ($paymentData['courses'] as $course)
    <div class="curso">
        <strong>{{ $course['name'] }}</strong><br>
        RUPE {{ $course['number'] }}: {{ $course['reference'] }}
    </div>
    @endforeach

    @if (request()->routeIs('enrollmentsWeb.receipt'))
    @php
        $enrollmentCode = \App\Models\Enrollment::findOrFail(session('enrollmentReceiptId'))->enrollmentCode;
    @endphp
    <p class="codigo-inscricao">
        {{ str_starts_with($enrollmentCode, '#') ? $enrollmentCode : '#'.$enrollmentCode }}
    </p>
    @endif

    <p class="aviso">
        Referências provisórias para teste; ainda não permitem pagamento.
    </p>
</body>

</html>