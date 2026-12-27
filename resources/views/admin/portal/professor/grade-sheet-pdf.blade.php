<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <title>Pauta - {{ $selectedSchoolClass->className }}</title>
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
            padding: 3px;
            text-align: center;
        }

        table {
            font-size: 8px;
        }

        th {
            background: #edf2f7;
        }

        .text-danger {
            color: #b02a37;
        }

        .text-primary {
            color: #0d6efd;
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
    <h1>sgSchool</h1>
    <h2>Pauta — {{ $selectedSchoolClass->className }}</h2>
    <p>{{ $academicYear->designation }} · {{ $selectedSchoolClass->course->courseName }}</p>

    <table>
        <thead>
            <tr>
                <th>Aluno</th>
                <th>N.º de estudante</th>
                @foreach ($rows->first()['subjects'] ?? [] as $subjectResult)
                    @foreach ([1 => '1.º tri.', 2 => '2.º tri.', 3 => '3.º tri.'] as $trimester => $label)
                        <th>{{ $subjectResult['subject']->name }} · {{ $label }}</th>
                    @endforeach
                    <th>{{ $subjectResult['subject']->name }} · média</th>
                @endforeach
                <th>Resultado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td>{{ $row['registration']->fullName }}</td>
                    <td>{{ $row['registration']->studentId }}</td>
                    @foreach ($row['subjects'] as $subjectResult)
                        @foreach ($subjectResult['trimester_averages'] as $average)
                            <td class="{{ $average >= 10 ? 'text-primary' : 'text-danger' }}">
                                {{ number_format($average, 2, ',', '.') }}
                            </td>
                        @endforeach
                        <td class="{{ $subjectResult['final_average'] >= 10 ? 'text-primary' : 'text-danger' }}">
                            {{ number_format($subjectResult['final_average'], 2, ',', '.') }}
                        </td>
                    @endforeach
                    <td>{{ $resultLabels[$row['result']] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 3 + (count($rows->first()['subjects'] ?? []) * 4) }}">
                        Ainda não existem alunos nesta turma.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
