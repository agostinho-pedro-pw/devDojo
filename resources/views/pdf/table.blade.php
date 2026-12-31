<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 28px 30px 42px;
        }

        body {
            color: #222;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 9px;
        }

        h1 {
            color: #173b67;
            font-size: 18px;
            margin: 0 0 5px;
        }

        .brand {
            color: #173b67;
            font-size: 12px;
            font-weight: bold;
            margin: 0 0 4px;
        }

        .metadata {
            margin: 0 0 4px;
        }

        .filters {
            margin: 12px 0;
        }

        .filters p {
            margin: 3px 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        thead {
            display: table-header-group;
        }

        th,
        td {
            border: 1px solid #c9cdd2;
            padding: 5px;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word;
        }

        th {
            background: #e8edf3;
            color: #173b67;
            font-weight: bold;
        }

        tbody tr:nth-child(even) {
            background: #f3f5f7;
        }

        .page-number {
            bottom: -25px;
            color: #555;
            font-size: 8px;
            position: fixed;
            right: 0;
        }

        .page-number::after {
            content: "Página " counter(page) " de " counter(pages);
        }
    </style>
</head>
<body>
    <p class="brand">SGSchool</p>
    <h1>{{ $title }}</h1>
    <p class="metadata">Emitido em: {{ $issuedAt }}</p>
    <p class="metadata">Total de registos: {{ $total }}</p>

    @if ($filters !== [])
        <div class="filters">
            @foreach ($filters as $label => $value)
                <p><strong>{{ $label }}:</strong> {{ $value }}</p>
            @endforeach
        </div>
    @endif

    <table>
        <thead>
            <tr>
                @foreach ($columns as $column)
                    <th>{{ $column }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($row as $value)
                        <td>{{ $value }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) }}">Nenhum registo encontrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="page-number"></div>
</body>
</html>
