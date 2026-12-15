@extends('layouts.admin')

@section('page-title', 'Todos os convocados')

@push('datatable-styles')
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
@endpush

@section('breadcrumb')
    @include('partials.admin.breadcrumb', [
        'items' => [
            ['label' => 'Início', 'url' => route('admin.index')],
            ['label' => 'Convocações', 'url' => route('admin.calls.index')],
            ['label' => 'Todos os convocados'],
        ],
    ])
@endsection

@section('content')
    <div class="container">
        {{-- Cabeçalho --}}
        <div class="page-header">
            <div class="page-header-title">
                <div class="icon-wrap">
                    <i class="bi bi-broadcast-pin"></i>
                </div>
                <div>
                    <h4>Todos os convocados</h4>
                    <span>
                        @if ($calls->isNotEmpty())
                            Vestibulinho {{ $process?->year ?? '' }} ·
                            {{ $calls->count() }} {{ $calls->count() === 1 ? 'candidato' : 'candidatos' }}
                        @endif
                    </span>
                </div>
            </div>
        </div>

        @if ($calls->isEmpty())
            <div class="alert alert-info" role="status">
                Ainda não há candidatos convocados neste processo seletivo.
            </div>
        @else
            <div class="row mb-3">
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <label for="pcd-filter" class="form-label">Exibir candidatos</label>
                    <select id="pcd-filter" class="form-select">
                        <option value="all">Todos os candidatos</option>
                        <option value="pcd">Somente PcDs</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table id="calls" class="table table-striped">
                    <thead class="table-success">
                        <tr>
                            <th scope="col" class="text-center">Chamada</th>
                            <th scope="col" class="text-center">Data</th>
                            <th scope="col" class="text-center">Hora</th>
                            <th scope="col" class="text-center">Classificação</th>
                            <th scope="col" class="text-center">Inscrição</th>
                            <th scope="col">Candidato</th>
                            <th scope="col">PcD</th>
                            <th scope="col"class="text-center">Reserva PcD</th>
                            <th scope="col"class="text-center">Status da chamada</th>
                        </tr>
                    </thead>
                    <tbody class="table-group-divider">
                        @foreach ($calls as $call)
                            @php($user = $call->result?->inscription?->user)
                            <tr>
                                <th scope="row" class="text-center">{{ $call->callList?->number ?? $call->call_number }}</th>
                                <th class="text-center">{{ $call->callList?->date?->format('d/m/Y') ?? $call->date->format('d/m/Y') }}</th>
                                <th class="text-center">{{ $call->callList?->time?->format('H:i') ?? $call->time->format('H:i') }}</th>
                                <td class="text-center">{{ $call->result?->ranking ?? '—' }}</td>
                                <td class="text-center">{{ $call->result?->inscription_id ?? '—' }}</td>
                                <td>{{ $user?->lgbt?->status === 'accepted' ? $user->lgbt->name : $user?->name }}</td>
                                <td>{{ $user?->pne?->status === 'accepted' ? 'Sim' : 'Não' }}</td>
                                <td class="text-center">{{ $call->is_pcd_reserve ? 'Sim' : 'Não' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $call->callList?->status === 'completed' ? 'success' : 'warning' }}">
                                        {{ $call->callList?->status === 'completed' ? 'Publicada' : 'Rascunho' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

@push('plugins')
    <script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>

    <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.colVis.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            const callsTable = $('#calls').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/pt-BR.json'
                },
                buttons: [
                    "excel",
                    {
                        extend: 'pdfHtml5',
                        orientation: 'portrait',
                        pageSize: 'A4',
                        exportOptions: {
                            columns: ':visible'
                        },
                        customize: function (doc) {
                            doc.content.forEach(function (item) {
                                if (item.table) {
                                    item.table.widths = Array(item.table.body[0].length + 1).join('*').split('');

                                    item.table.body.forEach(function (row) {
                                        row.forEach(function (cell) {
                                            cell.alignment = 'center';
                                        });
                                    });
                                }
                            });
                        }
                    },
                    "print",
                    "colvis"
                ],
                responsive: true,
                autoWidth: true,
                lengthChange: true,
                pageLength: 50,
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, "Todos"]
                ],
                ordering: true,
                info: true,
                dom: 'lBfrtip',
                // columnDefs: [
                //     {
                //         targets: [0, 1, 3, 4],
                //         className: 'text-center'
                //     }
                // ]
            });

            $('#pcd-filter').on('change', function() {
                const pcdOnly = this.value === 'pcd';
                callsTable.column(6).search(pcdOnly ? '^Sim$' : '', pcdOnly, false).draw();
            });
        });
    </script>
@endpush
