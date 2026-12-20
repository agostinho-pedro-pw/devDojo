<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <title>Ficha do Estudante</title>

    <style>
        body {
            color: #222;
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            line-height: 1.5;
        }

        .cabecalho {
            border-bottom: 2px solid #183b66;
            margin-bottom: 24px;
            padding-bottom: 12px;
            text-align: center;
        }

        .marca {
            color: #183b66;
            font-size: 18px;
            font-weight: bold;
        }

        h1 {
            color: #183b66;
            font-size: 22px;
            margin: 8px 0 0;
        }

        h2 {
            background: #183b66;
            color: #fff;
            font-size: 14px;
            margin: 20px 0 0;
            padding: 7px 10px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        td {
            border: 1px solid #ccc;
            padding: 8px 10px;
        }

        td:first-child {
            color: #555;
            font-weight: bold;
            width: 35%;
        }

        .rodape {
            border-top: 1px solid #ccc;
            color: #666;
            font-size: 11px;
            margin-top: 30px;
            padding-top: 10px;
            text-align: center;
        }
    </style>
</head>

<body>
    <header class="cabecalho">
        <div class="marca">sgSchool</div>
        <h1>Ficha do Estudante</h1>
    </header>

    <h2>Identificação</h2>
    <table>
        <tbody>
            <tr>
                <td>Nome completo</td>
                <td>{{ $registration->fullName ?: 'Não informado' }}</td>
            </tr>
            <tr>
                <td>Número de estudante</td>
                <td>{{ $registration->studentId }}</td>
            </tr>
        </tbody>
    </table>

    <h2>Dados pessoais</h2>
    <table>
        <tbody>
            <tr>
                <td>Data de nascimento</td>
                <td>{{ $registration->dateOfBirth?->format('d/m/Y') ?? 'Não informado' }}</td>
            </tr>
            <tr>
                <td>Género</td>
                <td>{{ $registration->gender ?: 'Não informado' }}</td>
            </tr>
            <tr>
                <td>Número do BI</td>
                <td>{{ $registration->idCard ?: 'Não informado' }}</td>
            </tr>
            <tr>
                <td>Telefone</td>
                <td>{{ $registration->phone ?: 'Não informado' }}</td>
            </tr>
            <tr>
                <td>E-mail</td>
                <td>{{ $registration->email ?: 'Não informado' }}</td>
            </tr>
        </tbody>
    </table>

    <h2>Dados académicos</h2>
    <table>
        <tbody>
            <tr>
                <td>Curso</td>
                <td>{{ $registration->course?->courseName ?: 'Não informado' }}</td>
            </tr>
            <tr>
                <td>Turma</td>
                <td>{{ $registration->schoolClass?->className ?: 'Não informado' }}</td>
            </tr>
            <tr>
                <td>Sala</td>
                <td>{{ $registration->schoolClass?->room?->designation ?: 'Não informado' }}</td>
            </tr>
            <tr>
                <td>Turno</td>
                <td>{{ \App\Models\Registration::SHIFTS[$registration->period] ?? $registration->period ?? 'Não informado' }}</td>
            </tr>
        </tbody>
    </table>

    <footer class="rodape">
        <div>Documento emitido em {{ $issuedAt->format('d/m/Y') }} às {{ $issuedAt->format('H:i') }}</div>
        <div>sgSchool</div>
    </footer>
</body>

</html>
