@extends('layouts.admin')

@section('page-title', 'Importar Prova')

@section('breadcrumb')
    @include('partials.admin.breadcrumb', [
        'items' => [['label' => 'Início', 'url' => route('admin.index')], ['label' => 'Provas']],
    ])
@endsection

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-header-title">
                <div class="icon-wrap">
                    <i class="bi bi-file-earmark-zip"></i>
                </div>
                <div>
                    <h4>Provas</h4>
                    <span>
                        {{ $archives->total() }}
                        {{ $archives->total() === 1 ? 'registro encontrado' : 'registros encontrados' }}
                    </span>
                </div>
            </div>
            <a href="{{ route('admin.archives.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Novo
            </a>
        </div>
        <div class="table-responsive">
            <table class="table-striped table">
                <thead class="table-success">
                    <tr>
                        <th scope="col">Ano</th>
                        <th scope="col">Prova</th>
                        <th scope="col">Gabarito</th>
                        <th scope="col" class="text-center">Status</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody class="table-group-divider">
                    @forelse($archives as $archive)
                        <tr>
                            <th scope="row">{{ $archive->year }}</th>
                            <td>
                                <a href="{{ Storage::url($archive->file) }}" target="_blank">
                                    Vestibulinho {{ $archive->year }} <i class="bi bi-box-arrow-up-right ms-1"></i>
                                </a>
                            </td>
                            <td>
                                @if ($archive->answer?->file)
                                    <a href="{{ Storage::url($archive->answer->file) }}" target="_blank">
                                        Gabarito {{ $archive->year }} <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="status-pill {{ $archive->status ? 'status-open' : 'status-closed' }}">
                                    <i class="bi bi-{{ $archive->status ? 'unlock' : 'lock' }}"></i>
                                    {{ $archive->status ? 'Publicado' : 'Não publicado' }}
                                </span>
                            </td>
                            <td class="d-flex gap-1">
                                <form id="archive-form-{{ $archive->id }}"
                                    action="{{ route('admin.archives.publish', ['archive' => $archive]) }}" method="POST"
                                    class="d-none">
                                    @csrf
                                    @method('PUT')
                                </form>
                                <button type="button"
                                    class="btn btn-sm btn-outline-{{ $archive->status ? 'warning' : 'success' }}"
                                    title="{{ $archive->status ? 'Ocultar' : 'Publicar' }}"
                                    onclick="confirmFilePublish({{ $archive->id }}, 'Vestibulinho {{ $archive->year }}')">
                                    <i class="bi bi-{{ $archive->status ? 'eye-slash' : 'eye' }}"></i>
                                    {{ $archive->status ? 'Ocultar' : 'Publicar' }}
                                </button>
                                
                                <a href="{{ route('admin.archives.edit', $archive->id) }}"
                                    class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i> Editar
                                </a>
                                <form id="delete-archive-form-{{ $archive->id }}" class="d-none"
                                    action="{{ route('admin.archives.destroy', ['archive' => $archive]) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        onclick="confirmArchiveDelete({{ $archive->id }}, 'Vestibulinho {{ $archive->year }}')">
                                        <i class="bi bi-trash"></i> Excluir
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Nenhuma prova cadastrada</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $archives->links() }}
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin/archives/publish.js') }}"></script>
    <script>
        // alerta de exclusão de arquivo
        function confirmArchiveDelete(id, name) {
            Swal.fire({
                title: 'Tem certeza?',
                text: `Deseja realmente excluir o arquivo ${name}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sim, excluir!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-archive-form-${id}`).submit();
                }
            });
        }
    </script>
@endpush
