<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Vestibulinho LF {{ $selectedProcess?->year ?? $process?->year }} - Relatório Geral</title>
    <style>
        @page {
            /* margin: 10mm; */
            margin: 8mm;
        }

        body {
            margin: 0;
            font-family: DejaVu Sans, sans-serif;
            /* font-size: 11px; */
            font-size: 9px;
        }

        h1 {
            font-size: 16px;
            margin-bottom: 4px;
        }

        .data {
            color: #666;
            margin-bottom: 12px;
        }

        .line {
            border-bottom: 1px solid black;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th,
        td {
            border: 1px solid #999;
            /* padding: 4px 6px; */
            padding: 3px;
            text-align: left;
            overflow-wrap: break-word;
        }

        th {
            background: #eee;
        }
    </style>
</head>

<body>

    <h1 class="line">Vestibulinho LF {{ $selectedProcess?->year ?? $process?->year }} - Relatório Geral -
        {{ $type === 'summary' ? 'Resumo' : 'Lista de candidatos' }}</h1>
    <div class="data">Gerado em {{ now()->format('d/m/Y H:i') }}</div>

    @if ($type === 'summary')

        @if ($groupBy === 'course_gender')

            <table>
                <thead>
                    <tr>
                        <th>Curso</th>
                        <th>Masculino</th>
                        <th>Feminino</th>
                        <th>Outro</th>
                        <th>Prefiro não informar</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($summary as $row)
                        <tr>
                            <td>{{ $row->grupo }}</td>
                            <td>{{ $row->masculino }}</td>
                            <td>{{ $row->feminino }}</td>
                            <td>{{ $row->outro }}</td>
                            <td>{{ $row->nao_informado }}</td>
                            <td>{{ $row->total }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th>Total geral</th>
                        <th>{{ $summary->sum('masculino') }}</th>
                        <th>{{ $summary->sum('feminino') }}</th>
                        <th>{{ $summary->sum('outro') }}</th>
                        <th>{{ $summary->sum('nao_informado') }}</th>
                        <th>{{ $summary->sum('total') }}</th>
                    </tr>
                </tfoot>
            </table>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Grupo</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($summary as $row)
                        <tr>
                            <td>{{ $row->grupo }}</td>
                            <td>{{ $row->total }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th>Total geral</th>
                        <th>{{ $summary->sum('total') }}</th>
                    </tr>
                </tfoot>
            </table>
        @endif
    @else
        @php
            $statusLabels = [
                'pending' => 'PENDENTE',
                'accepted' => 'ACEITO',
                'rejected' => 'REJEITADO',
            ];
        @endphp

        <table>
            <thead>
                <tr>
                    @foreach ($selectedColumns as $column)
                        <th>{{ \App\Services\ReportService::LIST_COLUMNS[$column] }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($inscriptions as $inscription)
                    <tr>
                        @foreach ($selectedColumns as $column)
                            @switch($column)
                                @case('registration')
                                    <td>{{ $inscription->id }}</td>
                                @break
                                @case('candidate')
                                    <td>{{ $inscription->user->name }}</td>
                                @break
                                @case('gender')
                                    <td>{{ $inscription->user->gender }}</td>
                                @break
                                @case('social_name')
                                    <td>{{ $inscription->user->lgbt?->name ?? '—' }}</td>
                                @break
                                @case('social_name_status')
                                    <td>{{ $statusLabels[$inscription->user->lgbt?->status] ?? '—' }}</td>
                                @break
                                @case('course')
                                    <td>{{ $inscription->course->name }}</td>
                                @break
                                @case('school')
                                    <td>{{ $inscription->user->academic?->school ?? '—' }}</td>
                                @break
                                @case('burgh')
                                    <td>{{ $inscription->user->burgh ?? '—' }}</td>
                                @break
                                @case('pcd_status')
                                    <td>{{ $statusLabels[$inscription->user->pne?->status] ?? '—' }}</td>
                                @break
                                @case('pcd_condition')
                                    <td>{{ $inscription->user->pne?->description ?? '—' }}</td>
                                @break
                                @case('pcd_support')
                                    <td>{{ $inscription->user->pne?->support ?? '—' }}</td>
                                @break
                            @endswitch
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ max(count($selectedColumns), 1) }}">Nenhum candidato encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    @endif

</body>

</html>
