<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <title>Boletim de {{ $registration->fullName }}</title>
    <style>
        body {
            color: #222;
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            line-height: 1.4;
        }

        .cabecalho {
            border-bottom: 2px solid #183b66;
            margin-bottom: 18px;
            padding-bottom: 10px;
            text-align: center;
        }

        .marca, h1, h2 {
            color: #183b66;
        }

        .marca {
            font-size: 16px;
            font-weight: bold;
        }

        h1 {
            font-size: 20px;
            margin: 6px 0;
        }

        h2 {
            font-size: 13px;
            margin: 16px 0 6px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #edf2f7;
        }

        .rodape {
            border-top: 1px solid #ccc;
            color: #666;
            font-size: 9px;
            margin-top: 20px;
            padding-top: 8px;
            text-align: center;
        }

        .nota-positiva {
            color: #0d6efd;
        }

        .nota-negativa {
            color: #dc3545;
        }
    </style>
</head>

<body>
    <header class="cabecalho">
        <div class="marca">sgSchool</div>
        <h1>Boletim escolar</h1>
        <div>Ano lectivo {{ $academicYear->designation }}</div>
    </header>

    <h2>Identificação do aluno</h2>
    <table>
        <tbody>
            <tr>
                <th>Nome</th>
                <td>{{ $registration->fullName ?: 'Não informado' }}</td>
                <th>N.º estudante</th>
                <td>{{ $registration->studentId }}</td>
            </tr>
            <tr>
                <th>Curso</th>
                <td>{{ $schoolClass->course?->courseName ?: 'Não informado' }}</td>
                <th>Turma</th>
                <td>
                    {{ $schoolClass->classLevel?->classLevelName }}
                    {{ $schoolClass->className }}
                </td>
            </tr>
        </tbody>
    </table>

    <h2>Notas, médias e faltas</h2>
    <table>
        <thead>
            <tr>
                <th>Disciplina</th>
                <th>1.º trimestre</th>
                <th>2.º trimestre</th>
                <th>3.º trimestre</th>
                <th>Média final</th>
                <th>Faltas</th>
                <th>Justificadas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($calculation['subjects'] as $subjectResult)
                <tr>
                    <td>{{ $subjectResult['subject']->name }}</td>
                    @foreach ($subjectResult['trimester_averages'] as $average)
                        <td class="{{ $studentPortal ? ($average >= 10 ? 'nota-positiva' : 'nota-negativa') : '' }}">
                            {{ number_format($average, 2, ',', '.') }}
                        </td>
                    @endforeach
                    <td class="{{ $studentPortal
                        ? ($subjectResult['final_average'] >= 10 ? 'nota-positiva' : 'nota-negativa')
                        : '' }}">
                        {{ number_format($subjectResult['final_average'], 2, ',', '.') }}
                    </td>
                    <td>{{ $subjectResult['total_absences'] }}</td>
                    <td>{{ $subjectResult['justified_absences'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Não existem disciplinas atribuídas para este ano lectivo.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Resultado final</h2>
    <table>
        <tbody>
            <tr>
                <th>Resultado</th>
                <td>{{ $studentPortal && $result === \App\Models\YearResult::INCOMPLETE
                    ? 'Em curso'
                    : ucfirst($result) }}</td>
            </tr>
        </tbody>
    </table>

    <footer class="rodape">
        Documento emitido em {{ $issuedAt->format('d/m/Y') }} às {{ $issuedAt->format('H:i') }} — sgSchool
    </footer>
</body>

</html>
