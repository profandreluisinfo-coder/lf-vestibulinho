@extends('layouts.forms')

@section('page-title', 'Endereço')

@section('content')

    <form id="inscription" class="row g-4 inscription-form" action="{{ route('inscription.step.address') }}" method="POST" novalidate>
        @csrf

        <h5 class="fw-semibold border-bottom pb-1">Endereço</h5>

        <div class="form-group col-md-4">
            <label for="zip" class="form-label required">CEP</label>
            <a class="text-decoration-none text-primary float-end"
                href="https://buscacepinter.correios.com.br/app/endereco/index.php"
                target="_blank" rel="noopener" style="font-size: 12px;">Não sabe seu CEP?</a>
            <input type="text" class="form-control @error('zip') is-invalid @enderror" id="zip" name="zip"
                value="{{ old('zip', session('step3.zip')) }}" inputmode="numeric" autocomplete="postal-code" required
                @error('zip') aria-invalid="true" aria-describedby="zip-erro" @enderror>
            @error('zip')
                <div id="zip-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group col-md-6">
            <label for="street" class="form-label required">Rua</label>
            <input type="text" class="form-control @error('street') is-invalid @enderror" id="street" name="street"
                value="{{ old('street', session('step3.street')) }}" autocomplete="address-line1" required
                @error('street') aria-invalid="true" aria-describedby="street-erro" @enderror>
            @error('street')
                <div id="street-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group col-md-2">
            <label for="home" class="form-label required">Número</label>
            <input type="text" class="form-control @error('home') is-invalid @enderror" id="home" name="home"
                value="{{ old('home', session('step3.home')) }}" required
                @error('home') aria-invalid="true" aria-describedby="home-erro" @enderror>
            @error('home')
                <div id="home-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group col-md-4">
            <label for="complement" class="form-label">Complemento (opcional)</label>
            <input type="text" class="form-control @error('complement') is-invalid @enderror" id="complement"
                name="complement" value="{{ old('complement', session('step3.complement')) }}" autocomplete="address-line2"
                @error('complement') aria-invalid="true" aria-describedby="complement-erro" @enderror>
            @error('complement')
                <div id="complement-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group col-md-8">
            <label for="burgh" class="form-label required">Bairro</label>
            <input type="text" class="form-control @error('burgh') is-invalid @enderror" id="burgh" name="burgh"
                value="{{ old('burgh', session('step3.burgh')) }}" autocomplete="address-level3" required
                @error('burgh') aria-invalid="true" aria-describedby="burgh-erro" @enderror>
            @error('burgh')
                <div id="burgh-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group col-md-6">
            <label for="city" class="form-label required">Cidade</label>
            <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city"
                value="{{ old('city', session('step3.city')) }}" autocomplete="address-level2" required
                @error('city') aria-invalid="true" aria-describedby="city-erro" @enderror>
            @error('city')
                <div id="city-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group col-md-6">
            <label for="state" class="form-label required">Estado</label>
            <select class="form-select form-select-md @error('state') is-invalid @enderror" id="state" name="state" required
                autocomplete="address-level1" @error('state') aria-invalid="true" aria-describedby="state-erro" @enderror>
                <option value="" {{ old('state', session('step3.state')) ? '' : 'selected' }}>Selecione o estado</option>
                <option value="AC" {{ old('state', session('step3.state')) == 'AC' ? 'selected' : '' }}>Acre</option>
                <option value="AL" {{ old('state', session('step3.state')) == 'AL' ? 'selected' : '' }}>Alagoas</option>
                <option value="AP" {{ old('state', session('step3.state')) == 'AP' ? 'selected' : '' }}>Amapá</option>
                <option value="AM" {{ old('state', session('step3.state')) == 'AM' ? 'selected' : '' }}>Amazonas</option>
                <option value="BA" {{ old('state', session('step3.state')) == 'BA' ? 'selected' : '' }}>Bahia</option>
                <option value="CE" {{ old('state', session('step3.state')) == 'CE' ? 'selected' : '' }}>Ceará</option>
                <option value="DF" {{ old('state', session('step3.state')) == 'DF' ? 'selected' : '' }}>Distrito Federal</option>
                <option value="ES" {{ old('state', session('step3.state')) == 'ES' ? 'selected' : '' }}>Espírito Santo</option>
                <option value="GO" {{ old('state', session('step3.state')) == 'GO' ? 'selected' : '' }}>Goiás</option>
                <option value="MA" {{ old('state', session('step3.state')) == 'MA' ? 'selected' : '' }}>Maranhão</option>
                <option value="MT" {{ old('state', session('step3.state')) == 'MT' ? 'selected' : '' }}>Mato Grosso</option>
                <option value="MS" {{ old('state', session('step3.state')) == 'MS' ? 'selected' : '' }}>Mato Grosso do Sul
                </option>
                <option value="MG" {{ old('state', session('step3.state')) == 'MG' ? 'selected' : '' }}>Minas Gerais</option>
                <option value="PA" {{ old('state', session('step3.state')) == 'PA' ? 'selected' : '' }}>Pará</option>
                <option value="PB" {{ old('state', session('step3.state')) == 'PB' ? 'selected' : '' }}>Paraíba</option>
                <option value="PR" {{ old('state', session('step3.state')) == 'PR' ? 'selected' : '' }}>Paraná</option>
                <option value="PE" {{ old('state', session('step3.state')) == 'PE' ? 'selected' : '' }}>Pernambuco</option>
                <option value="PI" {{ old('state', session('step3.state')) == 'PI' ? 'selected' : '' }}>Piauí</option>
                <option value="RJ" {{ old('state', session('step3.state')) == 'RJ' ? 'selected' : '' }}>Rio de Janeiro</option>
                <option value="RN" {{ old('state', session('step3.state')) == 'RN' ? 'selected' : '' }}>Rio Grande do Norte
                </option>
                <option value="RS" {{ old('state', session('step3.state')) == 'RS' ? 'selected' : '' }}>Rio Grande do Sul
                </option>
                <option value="RO" {{ old('state', session('step3.state')) == 'RO' ? 'selected' : '' }}>Rondônia</option>
                <option value="RR" {{ old('state', session('step3.state')) == 'RR' ? 'selected' : '' }}>Roraima</option>
                <option value="SC" {{ old('state', session('step3.state')) == 'SC' ? 'selected' : '' }}>Santa Catarina</option>
                <option value="SP" {{ old('state', session('step3.state')) == 'SP' ? 'selected' : '' }}>São Paulo</option>
                <option value="SE" {{ old('state', session('step3.state')) == 'SE' ? 'selected' : '' }}>Sergipe</option>
                <option value="TO" {{ old('state', session('step3.state')) == 'TO' ? 'selected' : '' }}>Tocantins</option>
            </select>
            @error('state')
                <div id="state-erro" class="invalid-feedback" role="alert">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="col-12 border-top pt-3">
            <a href="{{ route('inscription.step.certificate') }}" class="btn btn-sm btn-secondary">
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
    <script src="{{ asset('assets/js/services/cep.js') }}"></script>
    <script src="{{ asset('assets/js/inscription/rules/address.js') }}"></script>
@endpush
