<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <title>Pauta - {{ $selectedSchoolClass?->className ?? 'Todas as turmas' }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        body {
            color: #222;
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
        }

        h1,
        h2,
        p {
            margin: 0 0 5px;
            text-align: center;
        }

        h1 {
            font-size: 16px;
        }

        h2 {
            font-size: 13px;
        }

        table {
            border-collapse: collapse;
            margin-top: 12px;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 4px;
            text-align: center;
        }

        th {
            background: #edf2f7;
        }

        .text-danger {
            color: #b02a37;
        }

        .totais {
            margin-top: 12px;
            text-align: center;
        }

        .assinaturas {
            margin-top: 48px;
            text-align: center;
            width: 100%;
        }

        .assinaturas td {
            border: 0;
            width: 50%;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>
    <h1>{{ $schoolName }}</h1>
    <h2>Pauta escolar — {{ $periodLabel }}</h2>
    <p>
        Ano letivo: {{ $academicYear->designation }}
        @if ($selectedSchoolClass)
            |
            Curso: {{ $selectedSchoolClass->course->courseName }} |
            Classe: {{ $selectedSchoolClass->classLevel?->classLevelName }} |
            Turma: {{ $selectedSchoolClass->className }}
        @else
            | Turma: Todas
        @endif
    </p>

    @if ($selectedSchoolClass)
        @include('admin.gradeSheet._table', ['rows' => $rows])
    @else
        <table>
            <thead>
                <tr>
                    <th>N.º estudante</th>
                    <th>Nome</th>
                    <th>Turma</th>
                    <th>Média</th>
                    <th>Resultado</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($summaryRows as $summaryRow)
                    <tr>
                        <td>{{ $summaryRow['registration']->studentId }}</td>
                        <td>{{ $summaryRow['registration']->fullName }}</td>
                        <td>{{ $summaryRow['schoolClass']->className }}</td>
                        <td>{{ number_format($summaryRow['average'], 2, ',', '.') }}</td>
                        <td>{{ $resultLabels[$summaryRow['result']] ?? $resultLabels['incompleto'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Não existem alunos para esta pauta.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif

    @if ($period === 'final')
        <div class="totais">
            Total de aprovados: {{ $summary['aprovado'] }} |
            Total de reprovados: {{ $summary['reprovado'] }} |
            Total de incompletos: {{ $summary['incompleto'] }}
        </div>
    @endif

    <table class="assinaturas">
        <tbody>
            <tr>
                <td>O(a) Director(a)<br><br>________________________________</td>
                <td>O(a) Director(a) de Turma<br><br>________________________________</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
