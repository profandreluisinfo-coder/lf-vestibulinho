@extends('layouts.admin')

@section('page-title', 'Modelos de Autorização de Uso de Nome Social')

@section('breadcrumb')
    @include('partials.admin.breadcrumb', [
        'items' => [
            ['label' => 'Início', 'url' => route('admin.index')],
            ['label' => 'Modelos', 'url' => route('admin.templates.index')],
            ['label' => 'Editar'],
        ],
    ])
@endsection

@section('content')

    <div class="container">
        {{-- Cabeçalho da página --}}
        <div class="page-header">
            <div class="page-header-title">
                <div class="icon-wrap">
                    <i class="bi bi-book"></i>
                </div>
                <div>
                    <h4>Editar Modelo</h4>
                    <span>Edite o modelo de autorização de uso de nome social</span>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <form id="form-file" action="{{ route('admin.templates.update', ['template' => $template]) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    {{-- Arquivo relacionado --}}
                    <div class="form-group mb-2">
                        <label for="file" class="form-label required">Arquivo do modelo</label>
                        <div class="d-flex align-items-center gap-3">
                            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror"
                                id="file" aria-label="Selecione o arquivo do modelo">                            
                        </div>
                        @error('file')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <a href="{{ Storage::disk('public')->url($template->file_path) }}" target="_blank"
                        class="text-decoration-none float-end"><i class="bi bi-eye"></i> Arquivo atual</a>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="bi bi-check-lg"></i>Salvar
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

@endsection
