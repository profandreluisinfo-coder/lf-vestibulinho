@extends('layouts.admin')

@section('page-title', 'Relatório Geral')

@section('breadcrumb')
    @include('partials.admin.breadcrumb', [
        'items' => [['label' => 'Início', 'url' => route('admin.index')], ['label' => 'Relatórios']],
    ])
@endsection

@section('content')

    @php
        $checkedColumns = request()->has('columns_present')
            ? request()->input('columns', [])
            : $selectedColumns;
    @endphp

    <div class="container">

        <div class="page-header">
            <div class="page-header-title">
                <div class="icon-wrap">
                    <i class="bi bi-clipboard-data"></i>
                </div>
                <div>
                    <h4>Relatórios Personalizados</h4>
                    <span>
                        Crie relatórios personalizados utilizando diferentes critérios de filtro.
                    </span>
                </div>
            </div>
        </div>

        <div class="alert alert-light border mb-4">
            <h6 class="fw-bold mb-2">
                <i class="bi bi-info-circle me-1"></i> Como usar esta tela
            </h6>

            <p class="mb-2">
                Aqui você monta relatórios sobre os candidatos do vestibulinho escolhendo os filtros
                que quiser. Depois é só clicar em <strong>Gerar relatório</strong> ou em
                <strong>Exportar PDF</strong>.
            </p>

            <ul class="mb-2">
                <li>
                    <strong>Lista de candidatos:</strong> mostra um candidato por linha
                    com as colunas escolhidas abaixo. Se nenhuma seleção for enviada, usa Inscrição,
                    Candidato e Curso.
                </li>
                <li>
                    <strong>Resumo (contagem):</strong> mostra números. Use
                    <em>"Agrupar por"</em> para escolher como contar (por curso, gênero, escola, bairro...).
                </li>
                <li>
                    Os filtros podem ser <strong>combinados</strong>. Quanto mais você escolher,
                    mais específico fica o resultado.
                </li>
            </ul>

            <details>
                <summary class="fw-semibold" style="cursor: pointer;">Ver exemplos (clique para testar)</summary>

                <ul class="mt-2 mb-0">
                    <li>
                        <a href="{{ route('admin.reports.general', ['type' => 'summary', 'group_by' => 'course']) }}">
                            Quantos candidatos há em cada curso?
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('admin.reports.general', ['type' => 'summary', 'group_by' => 'course_gender']) }}">
                            Quantos homens e mulheres há em cada curso?
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.reports.general', ['pcd' => 'pending']) }}">
                            Quais candidatos PCD estão com a análise pendente?
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.reports.general', ['social_name' => 'accepted']) }}">
                            Quais candidatos tiveram o Nome Social aceito?
                        </a>
                    </li>
                    <li>
                        Quais candidatos vêm de uma escola específica? Digite parte do nome no campo
                        <strong>Escola</strong> e clique em <strong>Gerar relatório</strong>.
                    </li>
                    <li>
                        Para listar candidatos de um bairro, pesquise parte do nome e selecione o bairro
                        no campo <strong>Bairro</strong>. Para contar por bairro, selecione
                        <strong>Resumo</strong> e agrupe por <strong>Bairro</strong>.
                    </li>
                </ul>
            </details>
        </div>

        <form method="GET" action="{{ route('admin.reports.general') }}" class="row g-3 mb-4">

            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label">Tipo de relatório</label>
                <select id="report-type" name="type" class="form-select">
                    <option value="list" @selected(request('type', 'list') == 'list')>
                        Lista de candidatos
                    </option>
                    <option value="summary" @selected(request('type') == 'summary')>
                        Resumo (contagem)
                    </option>
                </select>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label">Agrupar por (só no Resumo)</label>
                <select name="group_by" class="form-select">
                    <option value="course" @selected(request('group_by', 'course') == 'course')>
                        Curso
                    </option>
                    <option value="gender" @selected(request('group_by') == 'gender')>
                        Gênero
                    </option>
                    <option value="school" @selected(request('group_by') == 'school')>Escola</option>
                    <option value="burgh" @selected(request('group_by') == 'burgh')>Bairro</option>
                    {{-- <option value="process" @selected(request('group_by') == 'process')>Processo/ano</option> --}}
                    <option value="course_gender" @selected(request('group_by') == 'course_gender')>Curso e Gênero</option>
                </select>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label">Curso</label>
                <select name="course_id" class="form-select">
                    <option value="">Todos</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label">Gênero</label>
                <select name="gender" class="form-select">
                    <option value="">Todos</option>
                    @foreach (\App\Models\User::GENDERS as $value => $label)
                        <option value="{{ $value }}" @selected(request('gender') == $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label">Pessoa com Deficiência</label>
                <select name="pcd" class="form-select">
                    <option value="">Todos os candidatos</option>
                    <option value="all" @selected(request('pcd') == 'all')>Somente PCDs</option>
                    <option value="pending" @selected(request('pcd') == 'pending')>PCD: Pendente</option>
                    <option value="accepted" @selected(request('pcd') == 'accepted')>PCD: Deferido</option>
                    <option value="rejected" @selected(request('pcd') == 'rejected')>PCD: Indeferido</option>
                </select>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label">Nome Social</label>
                <select name="social_name" class="form-select">
                    <option value="">Todos os candidatos</option>
                    <option value="all" @selected(request('social_name') == 'all')>
                        Somente com Nome Social
                    </option>
                    <option value="pending" @selected(request('social_name') == 'pending')>
                        Nome Social: Pendente
                    </option>
                    <option value="accepted" @selected(request('social_name') == 'accepted')>
                        Nome Social: Deferido
                    </option>
                    <option value="rejected" @selected(request('social_name') == 'rejected')>
                        Nome Social: Indeferido
                    </option>
                </select>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label">Escola (parte do nome)</label>
                <input type="text" name="school" class="form-control" placeholder="Ex.: João Silva"
                    value="{{ request('school') }}">
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <label for="burgh-search" class="form-label">Bairro</label>
                <input type="search" id="burgh-search" class="form-control mb-2"
                    placeholder="Pesquise para filtrar a lista" autocomplete="off">
                <select id="burgh-select" name="burgh" class="form-select">
                    <option value="">Todos os bairros</option>
                    @if (request('burgh') && !$burghs->contains(request('burgh')))
                        <option value="{{ request('burgh') }}" selected>{{ request('burgh') }}</option>
                    @endif
                    @foreach ($burghs as $burgh)
                        <option value="{{ $burgh }}" @selected(request('burgh') === $burgh)>{{ $burgh }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 {{ $type === 'summary' ? 'd-none' : '' }}" id="list-columns-options">
                <fieldset id="list-columns-fieldset" class="border rounded p-3" @disabled($type === 'summary')>
                    <legend class="float-none w-auto px-2 fs-6 mb-1">Defina as colunas do seu relatório</legend>
                    <input type="hidden" name="columns_present" value="1">
                    <div class="row g-2">
                        @foreach ($listColumns as $key => $label)
                            <div class="col-6 col-md-4 col-lg-3">
                                <label class="form-check">
                                    <input class="form-check-input" type="checkbox" name="columns[]"
                                        value="{{ $key }}" @checked(in_array($key, $checkedColumns, true))>
                                    <span class="form-check-label">{{ $label }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    <div class="form-text">Sem uma seleção anterior, a lista usa Inscrição, Candidato e Curso.</div>
                    @error('columns')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </fieldset>
            </div>

            <div class="col-12 col-md-6 d-flex flex-wrap align-items-end gap-2">

                <button type="submit" class="btn btn-sm btn-primary px-4 flex-fill flex-md-grow-0">
                    <i class="bi bi-file-earmark-bar-graph me-1"></i>
                    Gerar relatório
                </button>

                <button type="submit" formaction="{{ route('admin.reports.general.pdf') }}" formtarget="_blank"
                    class="btn btn-sm btn-outline-danger px-4 flex-fill flex-md-grow-0">
                    <i class="bi bi-file-earmark-pdf me-1"></i>
                    Exportar PDF
                </button>

            </div>

        </form>

        @if ($type === 'summary')

            @if ($groupBy === 'course_gender')

                {{-- RESUMO: Curso e Gênero --}}
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th scope="col">Curso</th>
                                <th scope="col">Masculino</th>
                                <th scope="col">Feminino</th>
                                <th scope="col">Outro</th>
                                <th scope="col">Prefiro não informar</th>
                                <th scope="col">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($summary as $row)
                                <tr>
                                    <th scope="row">{{ $row->grupo }}</th>
                                    <td>{{ $row->masculino }}</td>
                                    <td>{{ $row->feminino }}</td>
                                    <td>{{ $row->outro }}</td>
                                    <td>{{ $row->nao_informado }}</td>
                                    <td>{{ $row->total }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">Nenhum resultado encontrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th scope="row">Total geral</th>
                                <th>{{ $summary->sum('masculino') }}</th>
                                <th>{{ $summary->sum('feminino') }}</th>
                                <th>{{ $summary->sum('outro') }}</th>
                                <th>{{ $summary->sum('nao_informado') }}</th>
                                <th>{{ $summary->sum('total') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @else
                {{-- RESUMO: simples (Grupo / Total) --}}
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th scope="col">Grupo</th>
                                <th scope="col">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($summary as $row)
                                <tr>
                                    <th scope="row">{{ $row->grupo }}</th>
                                    <td>{{ $row->total }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2">Nenhum resultado encontrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th scope="row">Total geral</th>
                                <th>{{ $summary->sum('total') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        @else
            {{-- LISTA de candidatos --}}
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="table-success">
                        <tr>
                            @foreach ($selectedColumns as $column)
                                <th scope="col">{{ $listColumns[$column] }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="table-group-divider">
                        @forelse ($inscriptions as $inscription)
                            <tr>
                                @foreach ($selectedColumns as $column)
                                    @switch($column)
                                        @case('registration')
                                            <th scope="row">{{ $inscription->id }}</th>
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
                                            <td>@include('partials.reports.status-badge', ['status' => $inscription->user->lgbt?->status])</td>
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
                                            <td>@include('partials.reports.status-badge', ['status' => $inscription->user->pne?->status])</td>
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
                                <td colspan="{{ max(count($selectedColumns), 1) }}" class="text-center text-muted py-4">
                                    Nenhum candidato encontrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($inscriptions->hasPages())
                <div class="mt-3 overflow-auto">
                    {{ $inscriptions->withQueryString()->links() }}
                </div>
            @endif

        @endif

    </div> {{-- container --}}

    <script>
        (() => {
            const typeSelect = document.getElementById('report-type');
            const options = document.getElementById('list-columns-options');
            const fieldset = document.getElementById('list-columns-fieldset');
            const burghSearch = document.getElementById('burgh-search');
            const burghSelect = document.getElementById('burgh-select');

            const syncColumnOptions = () => {
                const isList = typeSelect.value === 'list';
                options.classList.toggle('d-none', !isList);
                fieldset.disabled = !isList;
            };

            typeSelect.addEventListener('change', syncColumnOptions);
            syncColumnOptions();

            const normalize = value => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('pt-BR');
            const burghOptions = Array.from(burghSelect.options).slice(1);

            burghSearch.addEventListener('input', () => {
                const term = normalize(burghSearch.value.trim());
                burghOptions.forEach(option => {
                    option.hidden = term !== '' && !normalize(option.textContent).includes(term);
                });

                const selectedOption = burghSelect.selectedOptions[0];
                if (selectedOption && selectedOption.value && selectedOption.hidden) {
                    burghSelect.value = '';
                }
            });

            burghSelect.addEventListener('change', () => {
                const selectedOption = burghSelect.selectedOptions[0];
                burghSearch.value = selectedOption?.value ? selectedOption.textContent.trim() : '';
            });
        })();
    </script>

@endsection
