@extends('layouts.forms')

@section('page-title', 'Dados Pessoais')

@section('content')

    <form id="inscription" class="row g-4 inscription-form" action="{{ route('inscription.step.personal') }}" method="POST"
        enctype="multipart/form-data" novalidate>
        @csrf

        <h5>Dados Pessoais</h5>
        <div class="form-group col-md-3">
            <label for="cpf" class="form-label required">CPF do candidato:</label>
            <input type="text" class="form-control @error('cpf') is-invalid @enderror" id="cpf" name="cpf"
                value="{{ old('cpf', session('step1.cpf')) }}" inputmode="numeric" required
                aria-describedby="cpf-ajuda{{ $errors->has('cpf') ? ' cpf-erro' : '' }}"
                @error('cpf') aria-invalid="true" @enderror>

            <div id="cpf-ajuda" class="form-text">Digite apenas os números.</div>

            @error('cpf')
                <div id="cpf-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group col-md-5">
            <label for="name" class="form-label required">Nome completo:</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name"
                value="{{ old('name', session('step1.name')) }}" required
                aria-describedby="name-ajuda{{ $errors->has('name') ? ' name-erro' : '' }}"
                @error('name') aria-invalid="true" @enderror>

            <div id="name-ajuda" class="form-text">Sem abreviações, como está no documento.</div>

            @error('name')
                <div id="name-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group col-md-4">
            <label for="birth" class="form-label required">Nascimento:</label>
            <input type="date" class="form-control @error('birth') is-invalid @enderror" id="birth" name="birth"
                value="{{ old('birth', session('step1.birth')) }}" required
                @error('birth') aria-invalid="true" aria-describedby="birth-erro" @enderror>

            @error('birth')
                <div id="birth-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group col-md-3">
            <label for="gender" class="form-label required">Gênero:</label>
            <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required
                @error('gender') aria-invalid="true" aria-describedby="gender-erro" @enderror>
                <option value="">Selecione...</option>
                <option value="1" {{ old('gender', session('step1.gender')) == '1' ? 'selected' : '' }}>Masculino
                </option>
                <option value="2" {{ old('gender', session('step1.gender')) == '2' ? 'selected' : '' }}>Feminino
                </option>
                <option value="3" {{ old('gender', session('step1.gender')) == '3' ? 'selected' : '' }}>Outro</option>
                <option value="4" {{ old('gender', session('step1.gender')) == '4' ? 'selected' : '' }}>Prefiro não
                    informar</option>
            </select>

            @error('gender')
                <div id="gender-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <fieldset class="form-group col-md-12"
            @error('social_name_option') aria-describedby="social_name_option-erro" @enderror>
            <legend class="form-label required fs-6">
                Deseja ser tratado pelo nome social/afetivo?
            </legend>

            <div class="mt-2">
                <div class="form-check form-check-inline">
                    <input class="form-check-input @error('social_name_option') is-invalid @enderror" type="radio"
                        name="social_name_option" id="radioYes" aria-controls="socialName" value="1" required
                        {{ old('social_name_option', session('step1.social_name_option')) == 1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="radioYes">
                        Sim, quero ser tratado(a) pelo nome social/afetivo
                    </label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input @error('social_name_option') is-invalid @enderror" type="radio"
                        name="social_name_option" id="radioNo" value="2"
                        {{ old('social_name_option', session('step1.social_name_option')) != 1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="radioNo">
                        Não, não quero ser tratado(a) pelo nome social/afetivo
                    </label>
                </div>
            </div>

            @error('social_name_option')
                <div id="social_name_option-erro" class="invalid-feedback d-block" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </fieldset>
        <div id="socialName" class="form-group col-md-12 d-none" aria-hidden="true">
            <label for="social_name" class="form-label required">Nome social/afetivo:</label>
            <input type="text" name="social_name" id="social_name"
                class="form-control @error('social_name') is-invalid @enderror"
                value="{{ old('social_name', session('step1.social_name')) }}" required
                @error('social_name') aria-invalid="true" aria-describedby="social_name-erro" @enderror>

            @error('social_name')
                <div id="social_name-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Área para anexar autorização do responsável legal -->
        <div id="authorizationDiv" class="form-group col-md-12 d-none" aria-hidden="true">

            @if (session('step1.authorization'))
                <div class="alert alert-info mt-3">
                    <p>
                        <strong>Arquivo já enviado.</strong>
                        <a href="{{ Storage::url(session('step1.authorization')) }}" target="_blank">
                            Visualizar PDF
                        </a>
                    </p>
                    <p class="mb-0">
                        Caso deseje avançar com a inscrição a partir deste ponto, deverá substituir o arquivo anexado.
                    </p>
                </div>
            @endif

            <label for="authorization" class="form-label required">
                Autorização do responsável legal para uso do nome social/afetivo:
            </label>
            <input type="file" name="authorization" id="authorization"
                class="form-control @error('authorization') is-invalid @enderror" aria-describedby="infoAuthorization{{ $errors->has('authorization') ? ' authorization-erro' : '' }}"
                @error('authorization') aria-invalid="true" @enderror>
            <small id="infoAuthorization" class="form-text fst-italic text-muted">
                <i class="bi bi-info-circle me-1"></i>
                Anexe a autorização preenchida e assinada pelo pai, mãe ou responsável legal, exclusivamente em PDF.
                Tamanho máximo: 5MB.
            </small>

            @error('authorization')
                <div id="authorization-erro" class="invalid-feedback" role="alert">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group col-md-3">
            <label for="nationality" class="form-label required">Nacionalidade:</label>
            @php
                $selectedNationality = old('nationality', session('step1.nationality'));
            @endphp
            <select class="form-select @error('nationality') is-invalid @enderror" id="nationality" name="nationality" required
                @error('nationality') aria-invalid="true" aria-describedby="nationality-erro" @enderror>
                <option value="">Selecione...</option>
                <option value="1" {{ $selectedNationality == 1 ? 'selected' : '' }}>Brasileira</option>
                <option value="2" {{ $selectedNationality == 2 ? 'selected' : '' }}>Brasileira naturalizada</option>
                <option value="3" {{ $selectedNationality == 3 ? 'selected' : '' }}>Estrangeira</option>
                <option value="4" {{ $selectedNationality == 4 ? 'selected' : '' }}>Portuguesa (com estatuto de
                    igualdade)</option>
            </select>

            @error('nationality')
                <div id="nationality-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group col-md-4">
            <label for="doc_type" class="form-label required">Documento (tipo):</label>
            @php
                $selectedDocType = old('doc_type', session('step1.doc_type'));
            @endphp
            <select class="form-select @error('doc_type') is-invalid @enderror" id="doc_type" name="doc_type" required
                @error('doc_type') aria-invalid="true" aria-describedby="doc_type-erro" @enderror>
                <option value="">Selecione...</option>
                <option value="1" {{ $selectedDocType == 1 ? 'selected' : '' }}>RG - Registro Geral</option>
                <option value="2" {{ $selectedDocType == 2 ? 'selected' : '' }}>CIN - Carteira de Identidade Nacional
                </option>
                <option value="3" {{ $selectedDocType == 3 ? 'selected' : '' }}>RNM - Registro Nacional Migratório
                </option>
            </select>
            @error('doc_type')
                <div id="doc_type-erro" class="invalid-feedback" role="alert">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group col-md-2">
            <label for="doc_number" class="form-label required">Documento (nº):</label>
            <input type="text" class="form-control @error('doc_number') is-invalid @enderror" id="doc_number"
                name="doc_number" minlength="7" maxlength="11" required
                value="{{ old('doc_number', session('step1.doc_number')) }}"
                @error('doc_number') aria-invalid="true" aria-describedby="doc_number-erro" @enderror>

            @error('doc_number')
                <div id="doc_number-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group col-md-3">
            <label for="expedition" class="form-label required">Documento (expedição):</label>
            <input type="date" class="form-control @error('expedition') is-invalid @enderror" id="expedition"
                name="expedition" value="{{ old('expedition', session('step1.expedition')) }}" required
                @error('expedition') aria-invalid="true" aria-describedby="expedition-erro" @enderror>

            @error('expedition')
                <div id="expedition-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group col-md-3">
            <label for="phone" class="form-label required">Telefone do candidato:</label>
            <input type="text" class="form-control phone-mask @error('phone') is-invalid @enderror" id="phone"
                name="phone" value="{{ old('phone', session('step1.phone')) }}" inputmode="tel" required
                @error('phone') aria-invalid="true" aria-describedby="phone-erro" @enderror>

            @error('phone')
                <div id="phone-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="col-12 pt-3">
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

@endsection

@push('plugins')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.6.0/cleave.min.js"></script>
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/cleave/masks.js') }}"></script>
    <script src="{{ asset('assets/js/inscription/rules/personal.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const socialNameOption1 = document.getElementById('radioYes');
            const socialNameOption2 = document.getElementById('radioNo');
            const socialNameDiv = document.getElementById('socialName');
            const authorizationDiv = document.getElementById('authorizationDiv');

            function toggleSocialNameField() {
                const useSocialName = socialNameOption1.checked;
                socialNameDiv.setAttribute('aria-hidden', String(!useSocialName));
                authorizationDiv.setAttribute('aria-hidden', String(!useSocialName));
                socialNameOption1.setAttribute('aria-expanded', String(useSocialName));

                if (useSocialName) {
                    socialNameDiv.classList.remove('d-none');
                    authorizationDiv.classList.remove('d-none');
                    document.getElementById('social_name').disabled = false;
                    document.getElementById('authorization').disabled = false;
                } else {
                    socialNameDiv.classList.add('d-none');
                    authorizationDiv.classList.add('d-none');
                    document.getElementById('social_name').disabled = true;
                    document.getElementById('authorization').disabled = true;
                }
            }

            socialNameOption1.addEventListener('change', toggleSocialNameField);
            socialNameOption2.addEventListener('change', toggleSocialNameField);

            setTimeout(toggleSocialNameField, 10);
        });
    </script>
@endpush
