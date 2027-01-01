<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <title>Ficha da Candidatura</title>

    <style>
        /* Mantém a ficha pronta para impressão numa página A4. */
        @page {
            size: A4;
            margin: 12mm 14mm;
        }

        body {
            color: #222;
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            line-height: 1.25;
            margin: 0;
        }

        h1 {
            color: #183b66;
            font-size: 20px;
            margin: 0 0 12px;
        }

        h2 {
            border-bottom: 1px solid #183b66;
            color: #183b66;
            font-size: 11px;
            margin: 12px 0 3px;
            padding: 0 0 3px;
        }

        table {
            border-collapse: collapse;
            page-break-inside: avoid;
            width: 100%;
        }

        td {
            border-bottom: 1px solid #e3e7ed;
            padding: 3px 6px;
            page-break-inside: avoid;
            vertical-align: top;
        }

        td:first-child {
            color: #555;
            font-weight: bold;
            width: 30%;
        }

        .rodape {
            border-top: 1px solid #ccc;
            color: #666;
            font-size: 9px;
            margin-top: 12px;
            padding-top: 5px;
            text-align: center;
        }
    </style>
</head>

<body>
    <h1>Ficha da Candidatura</h1>

    <h2>Identificação</h2>
    <table>
        <tbody>
            <tr>
                <td>Nome completo</td>
                <td>{{ $enrollment->fullName ?? 'Não informado' }}</td>
            </tr>
            <tr>
                <td>Código da inscrição</td>
                <td>{{ $enrollment->enrollmentCode ?? 'Não informado' }}</td>
            </tr>
            <tr>
                <td>Estado</td>
                <td>{{ ucfirst($enrollment->status ?: 'Não informado') }}</td>
            </tr>
            <tr>
                <td>Data da candidatura</td>
                <td>{{ $enrollment->created_at?->format('d/m/Y H:i') ?? 'Não informado' }}</td>
            </tr>
        </tbody>
    </table>

    <h2>Dados pessoais</h2>
    <table>
        <tbody>
            <tr>
                <td>Data de nascimento</td>
                <td>{{ $enrollment->dateOfBirth?->format('d/m/Y') ?? 'Não informado' }}</td>
            </tr>
            <tr>
                <td>Género</td>
                <td>{{ $enrollment->gender ?? 'Não informado' }}</td>
            </tr>
            <tr>
                <td>Número do BI</td>
                <td>{{ $enrollment->idCard ?? 'Não informado' }}</td>
            </tr>
            <tr>
                <td>Telefone</td>
                <td>{{ $enrollment->phone ?? 'Não informado' }}</td>
            </tr>
            <tr>
                <td>E-mail</td>
                <td>{{ $enrollment->email ?? 'Não informado' }}</td>
            </tr>
        </tbody>
    </table>

    <h2>Cursos pretendidos</h2>
    <table>
        <tbody>
            @if ($enrollment->course?->courseName)
            <tr>
                <td>1.ª opção</td>
                <td>{{ $enrollment->course->courseName }}</td>
            </tr>
            @endif
            @if ($enrollment->course2?->courseName)
            <tr>
                <td>2.ª opção</td>
                <td>{{ $enrollment->course2->courseName }}</td>
            </tr>
            @endif
            @if ($enrollment->course3?->courseName)
            <tr>
                <td>3.ª opção</td>
                <td>{{ $enrollment->course3->courseName }}</td>
            </tr>
            @endif
        </tbody>
    </table>

    @if ($enrollment->academicYear?->designation)
    <h2>Ano lectivo</h2>
    <table>
        <tbody>
            <tr>
                <td>Ano lectivo</td>
                <td>{{ $enrollment->academicYear?->designation ?? 'Não informado' }}</td>
            </tr>
        </tbody>
    </table>
    @endif

    <footer class="rodape">
        <div>Documento emitido em {{ $issuedAt->format('d/m/Y') }} às {{ $issuedAt->format('H:i') }}</div>
        <div>sgSchool</div>
    </footer>
</body>

</html>
