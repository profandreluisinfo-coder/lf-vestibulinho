@extends('layouts.admin')

@section('page-title', 'Lista de Usuários Cadastrados')

@push('datatable-styles')
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
@endpush

@section('breadcrumb')
    @include('partials.admin.breadcrumb', [
        'items' => [
            ['label' => 'Início', 'url' => route('admin.index')],
            ['label' => 'Usuários Cadastrados'],
        ],
    ])
@endsection

@section('content')

    <div class="container">
        <div class="page-header">
            <div class="page-header-title">
                <div class="icon-wrap">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <h4>Usuários Cadastrados</h4>
                    <span>
                        {{ $users->total() }}
                        {{ $users->total() === 1 ? 'registro encontrado' : 'registros encontrados' }}
                    </span>
                </div>
            </div>
        </div>
        
        <div class="mb-3">
            <label class="text-muted me-2">
                <input type="checkbox" id="filterVerified" class="form-check-input me-2"> Mostrar apenas e-mails verificados
            </label>
        </div>

        <div class="table-responsive">
            <table id="subscribers" class="table table-striped">
                <thead class="table-success">
                    <tr>
                        <th>E-mail</th>
                        <th class="text-center">Verificado</th>
                        <th>Registro</th>
                        <th>Validação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody class="table-group-divider">
                    @forelse ($users as $user)
                        <tr data-email-verified="{{ $user->email_verified_at ? '1' : '0' }}">
                            <th scope="row">
                                {{ $user?->email }}
                            </th>
                            <td class="text-center">
                                <i class="bi {{ $user->email_verified_at ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' }} fs-5"
                                    data-bs-toggle="popover" data-bs-trigger="hover"
                                    data-bs-content="{{ $user->email_verified_at ? 'Sim' : 'Não' }}"></i>
                                <span class="d-none">{{ $user->email_verified_at ? 'Sim' : 'Não' }}</span>
                            </td>
                            <td>
                                {{ $user->created_at->format('d/m/Y') }}
                            </td>
                            <td>
                                {{ $user->email_verified_at ? $user->email_verified_at->format('d/m/Y') : '-' }}
                            </td>
                            <td>
                                @if ($user->role === 'user' && $user?->inscription)
                                    <a href="{{ route('admin.inscriptions.show', $user->id) }}"
                                        class="btn btn-sm btn-outline-primary btn-sm">
                                        <i class="bi bi-search"></i> Detalhes
                                    </a>
                                @elseif ($user->role === 'guest' || ($user->role === 'user' && !$user?->inscription))
                                    <form id="delete-form-{{ $user->id }}"
                                        action="{{ route('admin.users.destroy', ['user' => $user]) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete({{ $user->id }}, '{{ addslashes($user->name) }}')">
                                            <i class="bi bi-trash"></i> Excluir
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Nenhum registro encontrado</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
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
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                if (settings.nTable.id !== 'subscribers' || !$('#filterVerified').prop('checked')) {
                    return true;
                }

                const row = settings.aoData[dataIndex].nTr;
                return $(row).data('email-verified') === 1;
            });

            const subscribersTable = $('#subscribers').DataTable({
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
                autoWidth: false,
                lengthChange: true,
                pageLength: 50,
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, "Todos"]
                ],
                ordering: true,
                info: true,
                dom: 'lBfrtip'
            });

            $('#filterVerified').on('change', function() {
                subscribersTable.draw();
            });
        });
    </script>
@endpush

@push('scripts')
    <script>
        // ✅ Função JavaScript para confirmação de exclusão (exemplo de uso abaixo)
        function confirmDelete(userId, userName) {
            Swal.fire({
                title: 'Tem certeza que deseja excluir o usuário?',
                html: `
            <strong>${userName}</strong><br><br>
            Esta ação irá excluir permanentemente o usuário e todos os seus dados associados.
        `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sim, excluir',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${userId}`).submit();
                }
            });
        }
    </script>
@endpush
