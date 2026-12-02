<?php

use App\Http\Controllers\Admin\AnalyseController;
use App\Http\Controllers\Admin\AppealController;
use App\Http\Controllers\Admin\ArchiveController;
use App\Http\Controllers\Admin\CallController;
use App\Http\Controllers\Admin\ChartController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\Admin\InscriptionController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProcessController;
use App\Http\Controllers\Admin\PublicationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TemplateController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PdfController;
use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Route;

// Login de admins
Route::middleware(['guest'])
    ->prefix('gestao')
    ->name('admin.')
    ->group(function () {
        Route::get('login', [LoginController::class, 'loginForAdmin'])
            ->name('auth')
            ->middleware('throttle:3,1');
    });

Route::prefix('gestao')
    ->middleware(['auth', IsAdmin::class])
    ->name('admin.')
    ->group(function () {

        Route::get('inicio', [DashboardController::class, 'index'])
            ->name('index');

        Route::get('graficos', [ChartController::class, 'index'])
            ->name('charts.index');

        Route::prefix('inscricoes')
            ->name('inscriptions.')
            ->group(function () {
                Route::get('candidaatos', [InscriptionController::class, 'index'])
                    ->name('index');
                Route::post('inscriptions/data', [InscriptionController::class, 'getData'])
                    ->name('get.data');
                Route::get('detalhes/{user}', [InscriptionController::class, 'show'])
                    ->name('show');
                Route::get('editar/{user}', [InscriptionController::class, 'edit'])
                    ->name('edit');
                Route::put('editar/{user}', [InscriptionController::class, 'update'])
                    ->name('update');
                Route::get('relatorio', [InscriptionController::class, 'pdf'])
                    ->name('pdf');
            });

        Route::post('posts/preview', [PostController::class, 'previewNew'])
            ->name('posts.preview.new');
        Route::post('posts/{post}/preview', [PostController::class, 'previewExisting'])
            ->name('posts.preview');
        Route::resource('posts', PostController::class);
        Route::delete('posts/{post}/attachments/{attachment}', [PostController::class, 'destroyAttachment'])
            ->name('posts.attachments.destroy');
        Route::patch('posts/{post}/toggle', [PostController::class, 'togglePublished'])
            ->name('posts.toggle');

        // Perguntas frequentes
        Route::prefix('faq')
            ->name('faqs.')
            ->group(function () {
                Route::get('/', [FaqController::class, 'index'])
                    ->name('index');
                Route::get('create', [FaqController::class, 'create'])
                    ->name('create');
                Route::post('gravar', [FaqController::class, 'store'])
                    ->name('store');
                Route::get('editar/{faq}', [FaqController::class, 'edit'])
                    ->name('edit');
                Route::put('editar/{faq}', [FaqController::class, 'update'])
                    ->name('update');
                Route::delete('excluir/{faq}', [FaqController::class, 'destroy'])
                    ->name('destroy');
                Route::put('publicar/{faq}', [FaqController::class, 'publish'])
                    ->name('publish');
                Route::put('update-order', [FaqController::class, 'updateOrder'])
                    ->name('updateOrder');
            });

        // Processo Seltivo
        Route::prefix('processo-seletivo')
            ->name('process.')
            ->group(function () {
                Route::get('detalhes', [ProcessController::class, 'show'])
                    ->name('show');
                Route::get('editar', [ProcessController::class, 'edit'])
                    ->name('edit');
                Route::put('atualizar', [ProcessController::class, 'update'])
                    ->name('update');
                Route::put('ativar/{sp}', [ProcessController::class, 'activate'])
                    ->name('activate');
                Route::post('liberacao/{type}', [ProcessController::class, 'toggleRelease'])
                    ->whereIn('type', ['location', 'result'])
                    ->name('release');
            });

        // Provas
        Route::prefix('prova')
            ->name('exam.')
            ->group(function () {
                Route::get('salas', [ExamController::class, 'show'])
                    ->name('show');
                Route::get('agendar', [ExamController::class, 'create'])
                    ->name('create');
                Route::post('salvar', [ExamController::class, 'store'])
                    ->name('store');
                Route::patch('finalizar', [ExamController::class, 'finalize'])
                    ->name('finalize');
                Route::delete('apagar-alocacao', [ExamController::class, 'destroy'])
                    ->name('destroy');
            });

        // Modelos de documentos
        Route::prefix('modelos')
            ->name('templates.')
            ->group(function () {
                Route::get('/', [TemplateController::class, 'index'])
                    ->name('index');
                Route::get('novo', [TemplateController::class, 'create'])
                    ->name('create');
                Route::post('salvar', [TemplateController::class, 'store'])
                    ->name('store');
                Route::get('editar/{template}', [TemplateController::class, 'edit'])
                    ->name('edit');
                Route::put('atualizar/{template}', [TemplateController::class, 'update'])
                    ->name('update');
                Route::delete('excluir/{template}', [TemplateController::class, 'destroy'])
                    ->name('destroy');
                Route::put('publicar/{template}', [TemplateController::class, 'publish'])
                    ->name('publish');
            });

        // Cursos: dados permanentes
        Route::prefix('cursos')
            ->name('courses.')
            ->controller(CourseController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('novo', 'create')->name('create');
                Route::post('salvar', 'store')->name('store');
                Route::get('editar/{course}', 'edit')->name('edit');
                Route::put('atualizar/{course}', 'update')->name('update');
                Route::delete('excluir/{course}', 'destroy')->name('destroy');
            });

        // Arquivos
        Route::prefix('arquivos')
            ->name('archives.')
            ->group(function () {
                Route::get('/', [ArchiveController::class, 'index'])
                    ->name('index');
                Route::get('novo', [ArchiveController::class, 'create'])
                    ->name('create');
                Route::post('salvar', [ArchiveController::class, 'store'])
                    ->name('store');
                Route::get('editar/{archive}', [ArchiveController::class, 'edit'])
                    ->name('edit');
                Route::put('atualizar/{archive}', [ArchiveController::class, 'update'])
                    ->name('update');
                Route::delete('excluir/{archive}', [ArchiveController::class, 'destroy'])
                    ->name('destroy');
                Route::put('publicar/{archive}', [ArchiveController::class, 'publish'])
                    ->name('publish');
            });

        // Publicações (liberação das listas públicas)
        Route::prefix('publicacoes')
            ->name('publications.')
            ->group(function () {
                Route::get('/', [PublicationController::class, 'index'])
                    ->name('index');
                Route::patch('{list}', [PublicationController::class, 'toggle'])
                    ->name('toggle');
            });

        // Exportação
        Route::prefix('exportar')
            ->name('export.')
            ->group(function () {
                Route::get('planilha-de-notas', [ExportController::class, 'index'])
                    ->name('index');
                Route::get('candidatos', [ExportController::class, 'exporToExcel'])
                    ->name('excel');
                Route::get('cursos/excel', [ExportController::class, 'coursesToExcel'])
                    ->name('courses.excel');
                Route::get('sexos/excel', [ExportController::class, 'gendersToExcel'])
                    ->name('genders.excel');
                Route::get('sexo-por-curso/excel', [ExportController::class, 'genderPerCourseToExcel'])
                    ->name('gender-course.excel');
                Route::get('bairros/excel', [ExportController::class, 'burghsToExcel'])
                    ->name('burghs.excel');
                Route::get('escolas/excel', [ExportController::class, 'schoolsToExcel'])
                    ->name('schools.excel');
                Route::get('inscricoes-por-dia/csv', [DashboardController::class, 'dailyCsv'])
                    ->name('daily.csv');
            });

        // Importação
        Route::prefix('importar')
            ->name('import.')
            ->group(function () {
                Route::get('notas-importadas', [ImportController::class, 'index'])
                    ->name('index'); // Lista os dados da classificação
                Route::patch('tornar-definitivo', [ImportController::class, 'finalize'])
                    ->name('finalize');
                Route::get('notas', [ImportController::class, 'create'])
                    ->name('create'); // exibe o formulário de importação da planilha de notas
                Route::post('notas/gravar', [ImportController::class, 'store'])
                    ->name('store'); // grava as notas importadas

            });

        // Alocações (PDFs)
        Route::prefix('alocacoes')
            ->name('allocations.')
            ->group(function () {
                Route::get('{type}', [PdfController::class, 'listsToPdf'])
                    ->whereIn('type', ['geral', 'salas', 'assinaturas'])
                    ->name('lists.pdf');
            });

        // Chamadas
        Route::prefix('chamadas')
            ->name('calls.')
            ->group(function () {
                Route::get('registros', [CallController::class, 'index'])->name('index');
                Route::get('novo', [CallController::class, 'create'])->name('create');
                Route::post('salvar', [CallController::class, 'store'])->name('store');
                Route::delete('apagar/{callList}', [CallController::class, 'destroy'])->name('destroy');
                Route::get('numero/{callListId}', [CallController::class, 'show'])->name('show');
                Route::patch('{callList}/finalizar', [CallController::class, 'finalize'])->name('finalize');
                Route::get('numero/{callListId}/pdf', [CallController::class, 'pdf'])->name('pdf');
                Route::get('convocados', [CallController::class, 'allCandidates'])->name('all');
            });

        // Local
        Route::prefix('location')
            ->name('location.')
            ->group(function () {
                Route::get('/', [LocationController::class, 'index'])->name('index');
                Route::get('novo', [LocationController::class, 'create'])->name('create');
                Route::post('salvar', [LocationController::class, 'store'])->name('store');
                Route::get('editar/{location}', [LocationController::class, 'edit'])->name('edit');
                Route::put('editar/{location}', [LocationController::class, 'update'])->name('update');
                Route::delete('excluir/{location}', [LocationController::class, 'destroy'])->name('destroy');
            });

        Route::prefix('relatorios')
            ->name('reports.')
            ->group(function () {
                Route::get('geral', [ReportController::class, 'general'])
                    ->name('general');
                Route::get('geral/pdf', [ReportController::class, 'generalPdf'])
                    ->name('general.pdf');
                Route::get('inscricoes-por-dia/pdf', [DashboardController::class, 'dailyPdf'])
                    ->name('daily.pdf');
                Route::get('cursos/pdf', [ReportController::class, 'coursesToPdf'])
                    ->name('courses.pdf');
                Route::get('sexos/pdf', [ReportController::class, 'gendersToPdf'])
                    ->name('genders.pdf');
                Route::get('sexo-por-curso/pdf', [ReportController::class, 'genderPerCourseToPdf'])
                    ->name('gender-course.pdf');
                Route::get('bairros/pdf', [ReportController::class, 'burghsToPdf'])
                    ->name('burghs.pdf');
                Route::get('escolas/pdf', [ReportController::class, 'schoolsToPdf'])
                    ->name('schools.pdf');
            });
        // Análises
        Route::prefix('analises')
            ->name('analyses.')
            ->group(function () {

                Route::get('pessoas-com-deficiencia', [AnalyseController::class, 'pcds'])
                    ->name('pcds');
                Route::get('nome-social', [AnalyseController::class, 'lgbts'])
                    ->name('lgbts');

                // Rotas genéricas (PcD / Nome Social)
                Route::prefix('{type}')->group(function () {
                    Route::get('{user}/deferir', [AnalyseController::class, 'showAccept'])->name('accept.form');
                    Route::get('{user}/indeferir', [AnalyseController::class, 'showReject'])->name('reject.form');
                    Route::patch('{user}/deferir', [AnalyseController::class, 'accept'])->name('accept');
                    Route::patch('{user}/indeferir', [AnalyseController::class, 'reject'])->name('reject');
                });

                Route::get('pdf/{type}/{id}', [AnalyseController::class, 'pdf'])
                    ->whereNumber('id')
                    ->name('pdf');
            });

        // Usuários
        Route::prefix('usuarios')
            ->name('users.')
            ->group(function () {
                Route::get('/', [UserController::class, 'index'])
                    ->name('index');
                Route::delete('excluir/{user}', [UserController::class, 'destroy'])
                    ->name('destroy');
            });

        // Recursos (PcD e Nome Social)
        Route::prefix('recursos')
            ->name('appeals.')
            ->group(function () {
                Route::get('/', [AppealController::class, 'index'])
                    ->name('index');

                Route::get('registrar/{user}/{type}', [AppealController::class, 'create'])
                    ->whereIn('type', ['pne', 'lgbt'])
                    ->name('create');

                Route::post('registrar/{user}/{type}', [AppealController::class, 'store'])
                    ->whereIn('type', ['pne', 'lgbt'])
                    ->name('store');

                Route::get('{appeal}', [AppealController::class, 'show'])
                    ->whereNumber('appeal')
                    ->name('show');

                Route::get('{appeal}/pdf', [AppealController::class, 'pdf'])
                    ->whereNumber('appeal')
                    ->name('pdf');

                Route::delete('{appeal}', [AppealController::class, 'destroy'])
                    ->whereNumber('appeal')
                    ->name('destroy');

                Route::patch('{appeal}/deferir', [AppealController::class, 'accept'])
                    ->name('accept');

                Route::patch('{appeal}/indeferir', [AppealController::class, 'reject'])
                    ->name('reject');
            });

        // Sistema
        Route::prefix('sistema')
            ->name('system.')
            ->group(function () {
                Route::get('redefinir-dados', [SettingController::class, 'index'])
                    ->name('index');
                Route::post('resetar', [SettingController::class, 'reset'])
                    ->name('reset');
                Route::post('backups/gerar', [SettingController::class, 'createBackup'])
                    ->name('backups.store');
                Route::get('backups', [SettingController::class, 'listBackups'])
                    ->name('backups.index');
                Route::get('backups/{filename}/download', [SettingController::class, 'downloadBackup'])
                    ->name('backups.download');
                Route::delete('backups/{filename}', [SettingController::class, 'deleteBackup'])
                    ->name('backups.delete');
            });
    });
