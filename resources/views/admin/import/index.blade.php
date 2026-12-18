@extends('layouts.admin')

@section('page-title', 'Classificação')

@section('breadcrumb')
    @include('partials.admin.breadcrumb', [
        'items' => [['label' => 'Início', 'url' => route('admin.index')], ['label' => 'Classificação']],
    ])
@endsection

@section('content')
    @php
        $show = \App\Models\Result::exists();

        $released = $process?->isResultReleased();
        $canRelease = (int) $stats->classified_count > 0;
        $confirmMessage = $released
            ? 'Retirar o resultado do ar? Os candidatos deixarão de vê-lo.'
            : 'Liberar o resultado para todos os candidatos?';
    @endphp

    <div class="container">
        {{-- Cabeçalho da página --}}
        <div class="page-header">
            <div class="page-header-title">
                <div class="icon-wrap">
                    <i class="bi bi-list-ol"></i>
                </div>
                <div>
                    <h4>Classificação</h4>
                    <span>
                        Notas importadas e situação de cada candidato no processo seletivo
                    </span>
                </div>
            </div>
        </div>
        {{-- Cabeçalho e ações --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                @if ((int) $stats->scored > 0)
                    <div class="mt-2">
                        <span class="badge bg-{{ $isPublished ? 'success' : 'warning text-dark' }}">
                            <i class="bi {{ $isPublished ? 'bi-check-circle' : 'bi-pencil-square' }} me-1"></i>
                            {{ $isPublished ? 'Definitivo' : 'Rascunho' }}
                        </span>
                        <small class="text-muted ms-1">Status administrativo do resultado.</small>
                    </div>
                @endif
            </div>
            @if ((int) $stats->scored > 0 && !$isPublished)
                <form id="finalize-result-form" method="POST" action="{{ route('admin.import.finalize') }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="bi bi-check-circle me-2"></i>Tornar definitivo
                    </button>
                </form>
            @endif
        </div>

        {{-- Situação da publicação --}}
        @if ($canRelease)
            @if ($released)
                <div class="alert alert-success py-2 small" role="status">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    Resultado liberado aos candidatos em {{ $process?->result_released_at->format('d/m/Y \à\s H:i') }}.
                    A importação de notas fica bloqueada enquanto ele estiver no ar.
                </div>
            @else
                <div class="alert alert-secondary py-2 small" role="status">
                    <i class="bi bi-eye-slash me-1"></i>
                    Resultado ainda não liberado: os candidatos não veem notas nem classificação.
                </div>
            @endif
        @endif

        {{-- Ações --}}

        @if ((int) $stats->scored === 0)

            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-clipboard-x fs-1 text-muted"></i>
                    <h6 class="mt-3">Nenhuma nota importada</h6>
                    <p class="text-muted mb-3">
                        Exporte a planilha, preencha os pontos e importe o arquivo para gerar a classificação.
                    </p>
                    <a href="{{ route('admin.import.create') }}" class="btn btn-primary btn-sm" aria-label="Importar notas">
                        <i class="bi bi-upload me-1"></i> Importar notas
                    </a>
                </div>
            </div>
        @else
            {{-- Resumo --}}
            <div class="row g-3 mb-4">
                <div class="col-6 col-xl">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex flex-column align-items-start">
                            <div class="text-muted small">Candidatos com nota</div>
                            <div class="fs-4 fw-semibold">{{ $stats->scored }}</div>
                            <button type="button" class="btn btn-outline-primary btn-sm mt-auto"
                                data-bs-toggle="modal" data-bs-target="#scoreDistributionModal">
                                <i class="bi bi-bar-chart-line me-1"></i>Ver distribuição
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small">Classificados</div>
                            <div class="fs-4 fw-semibold text-success">{{ $stats->classified_count }}</div>
                            <div class="text-muted small">
                                Limite do edital: {{ $limit }}
                                ({{ \App\Services\ExamRankingService::LIST_MULTIPLIER }} × {{ $vacancies }} vagas),
                                mais os empatados com o último
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex flex-column align-items-start">
                            <div class="text-muted small">Eliminados</div>
                            <div class="fs-4 fw-semibold text-danger">{{ $stats->eliminated_count }}</div>
                            <a href="{{ route('admin.import.index', array_filter(['situation' => 'eliminated', 'q' => $search], fn ($value) => $value !== null && $value !== '')) }}"
                                class="btn btn-outline-danger btn-sm mt-auto">
                                <i class="bi bi-filter me-1"></i>Ver eliminados
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small">Nota de corte</div>
                            @if ($stats->eligible_count > $limit)
                                <div class="fs-4 fw-semibold">{{ $stats->cutoff }}</div>
                                <div class="text-muted small">Menor nota entre os classificados</div>
                            @else
                                <div class="fs-4 fw-semibold">—</div>
                                <div class="text-muted small">
                                    Limite do edital não atingido: todos os candidatos com nota maior que zero estão classificados.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl">
                    <div class="card border-0 shadow-sm h-100 {{ $tied->isNotEmpty() ? 'border border-warning' : '' }}">
                        <div class="card-body">
                            <div class="text-muted small">Empates em nota e idade</div>
                            <div class="fs-4 fw-semibold {{ $tied->isNotEmpty() ? 'text-warning' : '' }}">
                                {{ $tied->sum('total') }}
                            </div>
                            <div class="text-muted small">
                                {{ $tied->isNotEmpty() ? 'Dividem a mesma posição; o edital não define outro critério de desempate.' : 'Nenhum empate.' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="scoreDistributionModal" tabindex="-1"
                aria-labelledby="scoreDistributionModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="scoreDistributionModalLabel">Distribuição das notas</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                        </div>
                        <div class="modal-body">
                            <p class="small text-muted mb-3">
                                Quantidade de candidatos por faixa de 10 pontos. Verde indica classificados; vermelho, eliminados.
                            </p>
                            <div style="height: 360px; max-height: 60vh; min-height: 260px;">
                                <canvas id="scoreDistributionChart" role="img"
                                    aria-label="Gráfico de candidatos por faixa de pontuação, divididos entre classificados e eliminados"
                                    aria-describedby="scoreDistributionText"></canvas>
                            </div>
                            <div class="visually-hidden" id="scoreDistributionText">
                                @foreach ($scoreDistribution as $bucket)
                                    {{ $bucket['label'] }} pontos: {{ $bucket['classified'] }} classificados e {{ $bucket['eliminated'] }} eliminados.
                                @endforeach
                            </div>
                            <script type="application/json" id="scoreDistributionData">@json($scoreDistribution)</script>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Fechar</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filtro por situação e busca --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <ul class="nav nav-pills small">
                    @foreach (['all' => 'Todos', 'classified' => 'Classificados', 'pcd' => 'PcD classificados', 'eliminated' => 'Eliminados', 'tied' => 'Empatados'] as $key => $label)
                        <li class="nav-item">
                            {{-- ROTA: esta mesma página (index) --}}
                            <a class="nav-link py-1 {{ $situation === $key ? 'active' : '' }}"
                                href="{{ route(
                                    'admin.import.index',
                                    array_filter([
                                        'situation' => $key === 'all' ? null : $key,
                                        'q' => $search,
                                    ]),
                                ) }}">
                                {{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                {{-- ROTA: esta mesma página (index) --}}
                <form method="GET" action="{{ route('admin.import.index') }}" class="d-flex gap-2" role="search">
                    @if ($situation !== 'all')
                        <input type="hidden" name="situation" value="{{ $situation }}">
                    @endif
                    <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm"
                        style="min-width: 260px;" placeholder="Nome ou número da inscrição" aria-label="Buscar candidato">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-search"></i><span class="visually-hidden">Buscar</span>
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('admin.import.index', array_filter(['situation' => $situation === 'all' ? null : $situation])) }}"
                            class="btn btn-outline-secondary btn-sm">Limpar</a>
                    @endif
                </form>
            </div>

            @if ($search !== '' || $situation !== 'all')
                <p class="text-muted small">
                    {{ $results->total() }} candidato(s) encontrado(s)
                    @if ($search !== '')
                        para “{{ $search }}”
                    @endif
                    @if ($situation !== 'all')
                        na lista filtrada
                    @endif
                    .
                </p>
            @endif

            {{-- Tabela --}}
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="text-center" style="width: 90px;">Posição</th>
                                <th scope="col" class="text-center" style="width: 110px;">Inscrição</th>
                                <th scope="col">Candidato</th>
                                <th scope="col" class="text-center" style="width: 130px;">Nascimento</th>
                                <th scope="col" class="text-center" style="width: 110px;">Pontuação</th>
                                <th scope="col" class="text-center" style="width: 150px;">Situação</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($results as $result)
                                @php($isTied = $tiedKeys->has($result->score . '|' . $result->birth))
                                <tr class="{{ $isTied ? 'table-warning' : '' }}">
                                    <th scope="row" class="text-center">{{ $result->ranking }}º</th>
                                    <td class="text-center text-muted">{{ $result->inscription_id }}</td>
                                    <td class="text-break">
                                        {{ $result->social_name ?? $result->name }}
                                        @if ($isTied)
                                            <i class="bi bi-exclamation-triangle text-warning ms-1"
                                                title="Empate em nota e idade"></i>
                                            <span class="visually-hidden">Empate em nota e idade</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        {{ \Carbon\Carbon::parse($result->birth)->format('d/m/Y') }}
                                    </td>
                                    <td class="text-center">{{ $result->score }}</td>
                                    <td class="text-center">
                                        @if ($result->classified)
                                            <span class="badge bg-success">Classificado</span>
                                        @else
                                            <span class="badge bg-secondary">Eliminado</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        {{ $search !== '' ? 'Nenhum candidato encontrado para a busca.' : 'Nenhum candidato nesta situação.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-3">
                {{ $results->links() }}
            </div>

        @endif

    </div>
@endsection

@push('scripts')
    @if ((int) $stats->scored > 0)
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
        <script src="{{ asset('assets/js/admin/import/score-distribution.js') }}?v={{ filemtime(public_path('assets/js/admin/import/score-distribution.js')) }}"></script>
    @endif
@endpush
