@php
    $columnsPerSubject = 4;
    $columnCount = 3 + ($pautaSubjects->count() * $columnsPerSubject)
        + ($period === 'final' ? 1 : 0);
@endphp

<table class="table table-bordered table-hover align-middle mb-0 pauta-table">
    <thead>
        <tr>
            <th scope="col" rowspan="2">N.º chamada</th>
            <th scope="col" rowspan="2">N.º estudante</th>
            <th scope="col" rowspan="2">Nome</th>
            @foreach ($pautaSubjects as $subject)
                <th scope="col" colspan="{{ $columnsPerSubject }}">{{ $subject->name }}</th>
            @endforeach
            @if ($period === 'final')
                <th scope="col" rowspan="2">Resultado</th>
            @endif
        </tr>
        <tr>
            @foreach ($pautaSubjects as $subject)
                @if ($period === 'final')
                    <th scope="col">1.º tri.</th>
                    <th scope="col">2.º tri.</th>
                    <th scope="col">3.º tri.</th>
                    <th scope="col">Média final</th>
                @else
                    <th scope="col">P1</th>
                    <th scope="col">P2</th>
                    <th scope="col">MAC</th>
                    <th scope="col">Média</th>
                @endif
            @endforeach
        </tr>
    </thead>
    <tbody>
        @forelse ($rows as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row['registration']->studentId }}</td>
                <td>{{ $row['registration']->fullName }}</td>
                @foreach ($row['subjects'] as $subjectRow)
                    @if ($period === 'final')
                        @foreach ([1, 2, 3] as $trimester)
                            @php($average = $subjectRow['trimester_averages'][$trimester] ?? null)
                            <td class="{{ $average !== null && $average < 10 ? 'text-danger' : '' }}">
                                {{ $average === null ? 'NNL' : number_format($average, 2, ',', '.') }}
                            </td>
                        @endforeach
                        @php($finalAverage = $subjectRow['final_average'])
                        <td class="{{ $finalAverage !== null && $finalAverage < 10 ? 'text-danger' : '' }}">
                            {{ $finalAverage === null ? 'NNL' : number_format($finalAverage, 2, ',', '.') }}
                        </td>
                    @else
                        @php($score = $subjectRow['score'])
                        @php($p1 = $score?->p1)
                        @php($p2 = $score?->p2)
                        @php($mac = $score?->mac)
                        @php($trimesterAverage = $score?->trimesterAverage())
                        <td class="{{ $p1 !== null && (float) $p1 < 10 ? 'text-danger' : '' }}">
                            {{ $p1 === null ? 'NNL' : number_format((float) $p1, 2, ',', '.') }}
                        </td>
                        <td class="{{ $p2 !== null && (float) $p2 < 10 ? 'text-danger' : '' }}">
                            {{ $p2 === null ? 'NNL' : number_format((float) $p2, 2, ',', '.') }}
                        </td>
                        <td class="{{ $mac !== null && (float) $mac < 10 ? 'text-danger' : '' }}">
                            {{ $mac === null ? 'NNL' : number_format((float) $mac, 2, ',', '.') }}
                        </td>
                        <td class="{{ $trimesterAverage !== null && $trimesterAverage < 10 ? 'text-danger' : '' }}">
                            {{ $trimesterAverage === null ? 'NNL' : number_format($trimesterAverage, 2, ',', '.') }}
                        </td>
                    @endif
                @endforeach
                @if ($period === 'final')
                    <td>{{ $resultLabels[$row['result']] ?? $resultLabels['incompleto'] }}</td>
                @endif
            </tr>
        @empty
            <tr>
                <td colspan="{{ $columnCount }}" class="text-center text-muted py-4">
                    Não existem alunos para esta pauta.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
