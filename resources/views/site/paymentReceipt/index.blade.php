<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Comprovativo de Inscrição</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 16mm;
        }

        body {
            margin: 0;
            color: #222;
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            line-height: 1.4;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .cabecalho {
            margin-bottom: 18px;
            width: 100%;
        }

        .titulo {
            color: #1a3a66;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            padding: 10px 0;
            border-bottom: 2px solid #1a3a66;
        }

        .codigo {
            margin: 0 0 14px;
            padding: 10px;
            border: 1px dashed #1a3a66;
            color: #222;
            text-align: center;
        }

        .codigo-label {
            font-size: 10px;
        }

        .codigo-valor {
            margin-top: 3px;
            font-size: 22px;
            font-weight: bold;
        }

        .dados th,
        .dados td,
        .referencias th,
        .referencias td {
            padding: 5px 7px;
            border: 1px solid #d5d5d5;
            text-align: left;
            vertical-align: top;
        }

        .dados th {
            width: 34%;
        }

        .secao-titulo {
            margin: 13px 0 6px;
            color: #222;
            font-size: 12px;
        }

        .avisos {
            margin-top: 12px;
            padding: 8px 10px;
            border: 1px solid #d5d5d5;
            color: #222;
        }

        .aviso-teste {
            margin: 0 0 6px;
        }

        .aviso-codigo {
            margin: 0;
        }

        .qr-code {
            margin-top: 10px;
            text-align: center;
            page-break-inside: avoid;
        }

        .qr-code img {
            display: block;
            width: 150px;
            height: 150px;
            margin: 0 auto 4px;
        }

        .qr-code p {
            margin: 0;
        }
    </style>
</head>

<body>
    <table class="cabecalho">
        <tr>
            <td class="titulo">Comprovativo de Inscrição</td>
        </tr>
    </table>

    <div class="codigo">
        <div class="codigo-label">Código oficial da inscrição</div>
        <div class="codigo-valor">{{ $paymentData['enrollment_code'] }}</div>
    </div>

    <table class="dados">
        <tbody>
            <tr>
                <th>Candidato</th>
                <td>{{ $paymentData['candidate'] }}</td>
            </tr>
            <tr>
                <th>Número do BI</th>
                <td>{{ $paymentData['id_card'] }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $paymentData['email'] }}</td>
            </tr>
            <tr>
                <th>Telefone</th>
                <td>{{ $paymentData['phone'] }}</td>
            </tr>
            @foreach ($paymentData['courses'] as $course)
                <tr>
                    <th>{{ $loop->iteration }}ª opção</th>
                    <td>{{ $course['name'] }}</td>
                </tr>
            @endforeach
            <tr>
                <th>Estado da inscrição</th>
                <td>{{ ucfirst($paymentData['status']) }}</td>
            </tr>
            <tr>
                <th>Pagamento</th>
                <td>{{ $paymentData['paymentStatus'] === 'pago' ? 'Pago' : 'Não pago' }}</td>
            </tr>
            <tr>
                <th>Data da inscrição</th>
                <td>{{ $paymentData['enrollment_date'] }}</td>
            </tr>
        </tbody>
    </table>

    <h2 class="secao-titulo">Referências de pagamento</h2>

    <table class="referencias">
        <thead>
            <tr>
                <th>Curso</th>
                <th>Referência RUPE</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($paymentData['courses'] as $course)
                <tr>
                    <td>{{ $course['name'] }}</td>
                    <td>RUPE {{ $course['number'] }}: {{ $course['reference'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="avisos">
        <p class="aviso-teste">Referências provisórias para teste; ainda não permitem pagamento.</p>
        <p class="aviso-codigo">
            Guarde o código para consultar o estado da sua candidatura ou apresentar na secretaria.
        </p>
    </div>

    <div class="qr-code">
        <img src="data:image/svg+xml;base64,{{ $qrCode }}" alt="Código QR">
        <p>Leia o código QR para ver os dados da candidatura</p>
    </div>
</body>

</html>
