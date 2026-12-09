@extends('layouts.forms')

@section('page-title', 'Dados Escolares')

@section('content')

    <form id="inscription" class="row g-4 inscription-form" action="{{ route('inscription.step.academic') }}" method="POST" novalidate>
        @csrf

        <h5 class="fw-semibold border-bottom pb-1">Dados Escolares</h5>

        <div class="form-group col-md-12">
            <label for="school_name" class="form-label required">Escola onde concluiu (concluirá) o Ensino
                Fundamental</label>
            <input list="schools" name="school_name" class="form-control @error('school_name') is-invalid @enderror"
                id="school_name" value="{{ old('school_name', session('step4.school_name')) }}" required
                aria-describedby="schoolHelp{{ $errors->has('school_name') ? ' school_name-erro' : '' }}"
                @error('school_name') aria-invalid="true" @enderror>
            <small id="schoolHelp" class="form-text text-muted"><i class="bi bi-info-circle" aria-hidden="true"></i> Escolha um item da lista ou digite o nome da
                sua escola.</small>

            <datalist id="schools">
                @foreach ($schools as $school)
                    <option value="{{ $school->name }}">
                @endforeach
            </datalist>

            @error('school_name')
                <div id="school_name-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group col-md-6">
            <label for="school_ra" class="form-label required">Registro Acadêmico - RA</label>
            <input type="text" name="school_ra" id="school_ra"
                class="form-control @error('school_ra') is-invalid @enderror"
                value="{{ old('school_ra', session('step4.school_ra')) }}" aria-describedby="raHelp{{ $errors->has('school_ra') ? ' school_ra-erro' : '' }}" required
                @error('school_ra') aria-invalid="true" @enderror>
            <small id="raHelp" class="form-text text-muted"><i class="bi bi-info-circle" aria-hidden="true"></i> Caso não tenha registro acadêmico, digite "000.000.000-0".</small>
            @error('school_ra')
                <div id="school_ra-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group col-md-6">
            <label for="school_year" class="form-label required">Ano em que concluiu (concluirá) o Ensino Fundamental</label>
            <input type="number" name="school_year" id="school_year"
                class="form-control @error('school_year') is-invalid @enderror"
                value="{{ old('school_year', session('step4.school_year')) }}" min="2025" required
                @error('school_year') aria-invalid="true" aria-describedby="school_year-erro" @enderror>
            @error('school_year')
                <div id="school_year-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group col-md-6">
            <label for="school_city" class="form-label required">Cidade</label>
            <input type="text" name="school_city" class="form-control @error('school_city') is-invalid @enderror"
                id="school_city" value="{{ old('school_city', session('step4.school_city')) }}" required
                autocomplete="address-level2" @error('school_city') aria-invalid="true" aria-describedby="school_city-erro" @enderror>
            @error('school_city')
                <div id="school_city-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group col-md-6">
            <label for="school_state" class="form-label required">Estado</label>
            <select class="form-select form-select-md @error('school_state') is-invalid @enderror" name="school_state"
                id="school_state" required @error('school_state') aria-invalid="true" aria-describedby="school_state-erro" @enderror>
                @php($selectedSchoolState = old('school_state', session('step4.school_state')))
                <option value="" {{ $selectedSchoolState ? '' : 'selected' }}>Selecione o estado</option>
                <option value="AC" {{ $selectedSchoolState == 'AC' ? 'selected' : '' }}>Acre</option>
                <option value="AL" {{ $selectedSchoolState == 'AL' ? 'selected' : '' }}>Alagoas</option>
                <option value="AP" {{ $selectedSchoolState == 'AP' ? 'selected' : '' }}>Amapá</option>
                <option value="AM" {{ $selectedSchoolState == 'AM' ? 'selected' : '' }}>Amazonas</option>
                <option value="BA" {{ $selectedSchoolState == 'BA' ? 'selected' : '' }}>Bahia</option>
                <option value="CE" {{ $selectedSchoolState == 'CE' ? 'selected' : '' }}>Ceará</option>
                <option value="DF" {{ $selectedSchoolState == 'DF' ? 'selected' : '' }}>Distrito Federal
                </option>
                <option value="ES" {{ $selectedSchoolState == 'ES' ? 'selected' : '' }}>Espírito Santo
                </option>
                <option value="GO" {{ $selectedSchoolState == 'GO' ? 'selected' : '' }}>Goiás</option>
                <option value="MA" {{ $selectedSchoolState == 'MA' ? 'selected' : '' }}>Maranhão</option>
                <option value="MT" {{ $selectedSchoolState == 'MT' ? 'selected' : '' }}>Mato Grosso
                </option>
                <option value="MS" {{ $selectedSchoolState == 'MS' ? 'selected' : '' }}>Mato Grosso do Sul
                </option>
                <option value="MG" {{ $selectedSchoolState == 'MG' ? 'selected' : '' }}>Minas Gerais
                </option>
                <option value="PA" {{ $selectedSchoolState == 'PA' ? 'selected' : '' }}>Pará</option>
                <option value="PB" {{ $selectedSchoolState == 'PB' ? 'selected' : '' }}>Paraíba</option>
                <option value="PR" {{ $selectedSchoolState == 'PR' ? 'selected' : '' }}>Paraná</option>
                <option value="PE" {{ $selectedSchoolState == 'PE' ? 'selected' : '' }}>Pernambuco
                </option>
                <option value="PI" {{ $selectedSchoolState == 'PI' ? 'selected' : '' }}>Piauí</option>
                <option value="RJ" {{ $selectedSchoolState == 'RJ' ? 'selected' : '' }}>Rio de Janeiro
                </option>
                <option value="RN" {{ $selectedSchoolState == 'RN' ? 'selected' : '' }}>Rio Grande do
                    Norte
                </option>
                <option value="RS" {{ $selectedSchoolState == 'RS' ? 'selected' : '' }}>Rio Grande do Sul
                </option>
                <option value="RO" {{ $selectedSchoolState == 'RO' ? 'selected' : '' }}>Rondônia</option>
                <option value="RR" {{ $selectedSchoolState == 'RR' ? 'selected' : '' }}>Roraima</option>
                <option value="SC" {{ $selectedSchoolState == 'SC' ? 'selected' : '' }}>Santa Catarina
                </option>
                <option value="SP" {{ $selectedSchoolState == 'SP' ? 'selected' : '' }}>São Paulo</option>
                <option value="SE" {{ $selectedSchoolState == 'SE' ? 'selected' : '' }}>Sergipe</option>
                <option value="TO" {{ $selectedSchoolState == 'TO' ? 'selected' : '' }}>Tocantins</option>
            </select>
            @error('school_state')
                <div id="school_state-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="col-12 border-top pt-3">
            <a href="{{ route('inscription.step.address') }}" class="btn btn-sm btn-secondary">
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

@endsection

@push('plugins')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.6.0/cleave.min.js"></script>
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/cleave/masks.js') }}"></script>
    <script src="{{ asset('assets/js/inscription/rules/academic.js') }}"></script>
@endpush
