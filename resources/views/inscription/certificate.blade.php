@extends('layouts.forms')

@section('page-title', 'Certidão de Nascimento')

@section('content')

    <form id="inscription" class="row g-4 inscription-form" action="{{ route('inscription.step.certificate') }}" method="POST" novalidate>
        @csrf

        <h5 class="fw-semibold border-bottom pb-1">Certidão de Nascimento</h5>
        <fieldset class="form-group"
            @error('certificateModel') aria-describedby="certificateModel-erro" @enderror>
            <legend class="fw-semibold required fs-6">Selecione o modelo da sua Certidão de Nascimento</legend>
            <div class="form-check">
                <input class="form-check-input @error('certificateModel') is-invalid @enderror" type="radio"
                    name="certificateModel" id="radio1" value="1" required
                    @error('certificateModel') aria-invalid="true" @enderror
                    {{ old('certificateModel', session('step2.certificateModel')) == 1 ? 'checked' : '' }}>
                <label class="form-check-label" for="radio1">
                    Novo (Matrícula de Registro Civil com 32 dígitos)
                </label>

                <button type="button" class="btn btn-sm btn-link text-decoration-none" data-bs-toggle="modal"
                    data-bs-target="#newCertificateModal">
                    Ver modelo da certidão nova <i class="bi bi-search ms-1" aria-hidden="true"></i>
                </button>
            </div>
            <div class="form-check">
                <input class="form-check-input @error('certificateModel') is-invalid @enderror" type="radio"
                    name="certificateModel" id="radio2" value="2" required
                    @error('certificateModel') aria-invalid="true" @enderror
                    {{ old('certificateModel', session('step2.certificateModel')) == 2 ? 'checked' : '' }}>

                <label class="form-check-label" for="radio2">
                    Antigo (Folhas, Livro, Número e Município de Nascimento)
                </label>

                <button type="button" class="btn btn-sm btn-link text-decoration-none" data-bs-toggle="modal"
                    data-bs-target="#oldCertificateModal">
                    Ver modelo da certidão antiga <i class="bi bi-search ms-1" aria-hidden="true"></i>
                </button>
            </div>

            @error('certificateModel')
                <div id="certificateModel-erro" class="invalid-feedback d-block" role="alert">
                    {{ $message }}
                </div>
            @enderror

        </fieldset>
        <div class="form-group col-md-12 d-none" id="newCertificateModel">
            <label for="new_number" class="form-label required">Matrícula</label>
            <input type="text" class="form-control @error('new_number') is-invalid @enderror" id="new_number"
                name="new_number" value="{{ old('new_number', session('step2.new_number')) }}" required
                inputmode="numeric" aria-describedby="new_number-ajuda{{ $errors->has('new_number') ? ' new_number-erro' : '' }}"
                @error('new_number') aria-invalid="true" @enderror>
            <div id="new_number-ajuda" class="form-text">Informe os 32 dígitos da matrícula.</div>

            @error('new_number')
                <div id="new_number-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group col-md-4 d-none oldCertificateModel">
            <label for="fls" class="form-label required">Folhas</label>
            <input type="text" class="form-control @error('fls') is-invalid @enderror" id="fls" name="fls"
                value="{{ old('fls', session('step2.fls')) }}" required inputmode="numeric"
                @error('fls') aria-invalid="true" aria-describedby="fls-erro" @enderror>

            @error('fls')
                <div id="fls-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group col-md-4 d-none oldCertificateModel">
            <label for="book" class="form-label required">Livro de Registro</label>
            <input type="text" class="form-control @error('book') is-invalid @enderror" id="book" name="book"
                value="{{ old('book', session('step2.book')) }}" required
                @error('book') aria-invalid="true" aria-describedby="book-erro" @enderror>

            @error('book')
                <div id="book-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group col-md-4 d-none oldCertificateModel">
            <label for="old_number" class="form-label required">Termo ou Número da certidão:</label>
            <input type="text" class="form-control @error('old_number') is-invalid @enderror" id="old_number"
                name="old_number" value="{{ old('old_number', session('step2.old_number')) }}" required
                inputmode="numeric" @error('old_number') aria-invalid="true" aria-describedby="old_number-erro" @enderror>

            @error('old_number')
                <div id="old_number-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group col-md-4 d-none oldCertificateModel">
            <label for="municipality" class="form-label required">Município de Nascimento</label>
            <input type="text" class="form-control @error('municipality') is-invalid @enderror" id="municipality"
                name="municipality" value="{{ old('municipality', session('step2.municipality')) }}" required
                @error('municipality') aria-invalid="true" aria-describedby="municipality-erro" @enderror>

            @error('municipality')
                <div id="municipality-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="col-12 border-top pt-3">
            <a href="{{ route('inscription.step.personal') }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-arrow-left-circle me-2" aria-hidden="true"></i>Voltar
            </a>

            <button type="submit" class="btn btn-primary btn-sm w-auto">
                <span class="btn-text">
                    <i class="bi bi-arrow-right-circle me-2"></i> Avançar
                </span>
                <span class="btn-spinner d-none">
                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                    Processando...
                </span>
            </button>
        </div>
    </form>

    <div class="modal fade" id="newCertificateModal" tabindex="-1" aria-labelledby="newCertificateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center" id="newCertificateModalLabel">Modelo de Certidão de Nascimento (modelo novo)</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <img src="{{ asset('assets/img/certidao-nascimento-nova.webp') }}" class="img-fluid" width="800"
                        alt="Certidão de Nascimento Modelo Novo">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="oldCertificateModal" tabindex="-1" aria-labelledby="oldCertificateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center" id="oldCertificateModalLabel">Modelo de Certidão de Nascimento (modelo antigo)</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <img src="{{ asset('assets/img/certidao-nascimento-antiga.webp') }}" class="img-fluid"
                        width="800" alt="Certidão de Nascimento Modelo Antigo">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('plugins')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.6.0/cleave.min.js"></script>
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/inscription/ui/certificates.js') }}"></script>
    <script src="{{ asset('assets/js/cleave/masks.js') }}"></script>
    <script src="{{ asset('assets/js/inscription/rules/certificate.js') }}"></script>
@endpush
