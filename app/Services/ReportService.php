<?php

namespace App\Services;

use App\Models\Inscription;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ReportService
{
    public const LIST_COLUMNS = [
        'registration' => 'Inscrição',
        'candidate' => 'Candidato',
        'gender' => 'Gênero',
        'social_name' => 'Nome Social',
        'social_name_status' => 'Situação do Nome Social',
        'course' => 'Curso',
        'school' => 'Escola',
        'burgh' => 'Bairro',
        'pcd_status' => 'Situação PcD',
        'pcd_condition' => 'Condição',
        'pcd_support' => 'Suporte necessário',
    ];

    public const DEFAULT_LIST_COLUMNS = ['registration', 'candidate', 'course'];

    // Monta a consulta com os filtros (usada pela Lista e pelo Resumo)
    private function filteredQuery(array $filters): Builder
    {
        $query = Inscription::query();

        if (! empty($filters['course_id'])) {
            $query->where('course_id', $filters['course_id']);
        }

        if (! empty($filters['gender'])) {
            $query->whereHas('user', function ($q) use ($filters) {
                $q->where('gender', $filters['gender']);
            });
        }

        if (! empty($filters['pcd'])) {
            $query->whereHas('user.pne', function ($q) use ($filters) {
                if ($filters['pcd'] !== 'all') {
                    $q->where('status', $filters['pcd']);
                }
            });
        }

        if (! empty($filters['social_name'])) {
            $query->whereHas('user.lgbt', function ($q) use ($filters) {
                if ($filters['social_name'] !== 'all') {
                    $q->where('status', $filters['social_name']);
                }
            });
        }

        // Escola: busca por parte do nome
        if (! empty($filters['school'])) {
            $query->whereHas('user.academic', function ($q) use ($filters) {
                $q->where('school', 'like', '%' . $filters['school'] . '%');
            });
        }

        if (! empty($filters['burgh'])) {
            $query->whereHas('user', function ($q) use ($filters) {
                $q->where('burgh', $filters['burgh']);
            });
        }

        // Processo/ano
        if (! empty($filters['process_id'])) {
            $query->where('inscriptions.process_id', $filters['process_id']);
        }

        return $query;
    }

    // RELATÓRIO TIPO LISTA
    public function candidatesList(array $filters): LengthAwarePaginator
    {
        return $this->listQuery($filters)
            ->latest('id')
            ->paginate(25)
            ->withQueryString();
    }

    // Mesma lista, mas SEM paginação (para o PDF)
    public function candidatesListAll(array $filters): \Illuminate\Database\Eloquent\Collection
    {
        return $this->listQuery($filters)
            ->latest('id')
            ->get();
    }

    /** Bairros que aparecem em inscrições, sem valores vazios e em ordem alfabética. */
    public function availableBurghs(): Collection
    {
        return DB::table('users')
            ->join('inscriptions', 'inscriptions.user_id', '=', 'users.id')
            ->whereNotNull('users.burgh')
            ->whereRaw("TRIM(users.burgh) <> ''")
            ->distinct()
            ->orderBy('users.burgh')
            ->pluck('users.burgh');
    }

    /** Consulta da lista com apenas os campos e relações escolhidos. */
    private function listQuery(array $filters): Builder
    {
        $allowed = array_keys(self::LIST_COLUMNS);
        $columns = array_values(array_intersect($filters['columns'] ?? self::DEFAULT_LIST_COLUMNS, $allowed));
        if ($columns === []) {
            $columns = self::DEFAULT_LIST_COLUMNS;
        }

        $with = [];
        $userFields = ['id'];

        if (in_array('candidate', $columns, true)) {
            $userFields[] = 'name';
        }
        if (in_array('gender', $columns, true)) {
            $userFields[] = 'gender';
        }
        if (in_array('burgh', $columns, true)) {
            $userFields[] = 'burgh';
        }
        if (in_array('social_name', $columns, true) || in_array('social_name_status', $columns, true)) {
            $with[] = 'user.lgbt:id,user_id,name,status';
        }
        if (in_array('school', $columns, true)) {
            $with[] = 'user.academic:id,user_id,school';
        }
        if (array_intersect(['pcd_status', 'pcd_condition', 'pcd_support'], $columns)) {
            $with[] = 'user.pne:id,user_id,status,description,support';
        }
        if (in_array('course', $columns, true)) {
            $with[] = 'course:id,name';
        }
        if (count($userFields) > 1 || count($with) > 0 && collect($with)->contains(fn ($relation) => str_starts_with($relation, 'user.'))) {
            $with[] = 'user:' . implode(',', array_unique($userFields));
        }

        $query = $this->filteredQuery($filters)
            ->select(['id', 'user_id', 'course_id']);

        if ($with !== []) {
            $query->with($with);
        }

        return $query;
    }

    // RELATÓRIO TIPO RESUMO
    public function summary(array $filters, string $groupBy): Collection
    {
        if ($groupBy === 'course_gender') {
            return $this->courseByGender($filters);
        }

        // Lista permitida: só estes agrupamentos existem
        $columns = [
            'course'  => 'courses.name',
            'gender'  => 'users.gender',
            'school'  => 'academics.school',
            'burgh'   => 'users.burgh',
            'process' => 'processes.year',
        ];

        $column = $columns[$groupBy] ?? $columns['course'];

        $rows = $this->filteredQuery($filters)
            ->join('courses', 'courses.id', '=', 'inscriptions.course_id')
            ->join('users', 'users.id', '=', 'inscriptions.user_id')
            ->leftJoin('academics', 'academics.user_id', '=', 'users.id')
            ->leftJoin('processes', 'processes.id', '=', 'inscriptions.process_id')
            ->select($column . ' as grupo', DB::raw('COUNT(inscriptions.id) as total'))
            ->groupBy($column)
            ->orderByDesc('total')
            ->get();

        // O gênero vem como número (1, 2...). Aqui viramos texto.
        if ($groupBy === 'gender') {
            $rows->transform(function ($row) {
                $row->grupo = \App\Models\User::GENDERS[$row->grupo] ?? $row->grupo;
                return $row;
            });
        }

        // Quem não tem o dado (ex.: sem escola cadastrada) aparece como "Não informado"
        $rows->transform(function ($row) {
            if ($row->grupo === null || $row->grupo === '') {
                $row->grupo = 'Não informado';
            }
            return $row;
        });

        return $rows;
    }

    // RESUMO: CURSO x GÊNERO
    private function courseByGender(array $filters): Collection
    {
        return $this->filteredQuery($filters)
            ->join('courses', 'courses.id', '=', 'inscriptions.course_id')
            ->join('users', 'users.id', '=', 'inscriptions.user_id')
            ->select(
                'courses.name as grupo',
                DB::raw('SUM(CASE WHEN users.gender = 1 THEN 1 ELSE 0 END) as masculino'),
                DB::raw('SUM(CASE WHEN users.gender = 2 THEN 1 ELSE 0 END) as feminino'),
                DB::raw('SUM(CASE WHEN users.gender = 3 THEN 1 ELSE 0 END) as outro'),
                DB::raw('SUM(CASE WHEN users.gender = 4 THEN 1 ELSE 0 END) as nao_informado'),
                DB::raw('COUNT(inscriptions.id) as total')
            )
            ->groupBy('courses.name')
            ->orderBy('courses.name')
            ->get();
    }
}
