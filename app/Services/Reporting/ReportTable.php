<?php

namespace App\Services\Reporting;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class ReportTable
{
    public function __construct(private Records $records) {}

    public static function rate(int $count,int $total): string
    {
        return $total ? number_format(100 * $count / $total, 1).'%' : 'N/A';
    }

    public function totals(Builder $query,string $key,?string $group = null): Builder
    {
        $fields = explode(' ',ReportScope::catalog()[$key][2]);
        $totals = (clone $query)->selectRaw('count(*) as records');
        if ($group) {
            $totals->selectRaw("coalesce(nullif(trim(`$group`),''),'Unspecified') as category")->groupBy('category');
        }
        if (in_array('learner',$fields)) {
            $totals->selectRaw('count(distinct learner_id) as learners');
        }
        if (in_array('gender',$fields)) {
            $totals->selectRaw("count(distinct case when gender='Male' then learner_id end) male,
                count(distinct case when gender='Female' then learner_id end) female");
        }
        if (in_array('result',$fields)) {
            $totals->selectRaw("count(case when result='Competent' then 1 end) competent,
                count(case when result='Not Yet Competent' then 1 end) not_yet_competent,
                count(case when result='Pending' then 1 end) pending,
                count(case when result='Unverified' then 1 end) unverified,
                count(distinct case when result in ('Competent','Not Yet Competent') then learner_id end) assessed");
        }
        if (in_array('training_status',$fields)) {
            $totals->selectRaw("count(case when training_status='Completed' then 1 end) completed,
                count(case when training_status in ('Active','Completed') then 1 end) cohort");
        }
        if (in_array('outcome',$fields)) {
            $totals->selectRaw("count(case when outcome='Passed' then 1 end) passed,
                count(case when outcome='Failed' then 1 end) failed,
                count(case when outcome='Pending' then 1 end) pending,
                count(case when outcome='Incomplete' then 1 end) incomplete,
                count(distinct case when outcome in ('Failed','Incomplete') then learner_id end) deficiencies");
        }
        if (in_array('assignments',$fields)) {
            $totals->selectRaw("coalesce(sum(assignments),0) workload,count(case when assignments>0 then 1 end) assigned_staff");
        }
        return $totals;
    }

    public static function summary(object $counts): array
    {
        $summary = (array) $counts;
        if (isset($counts->competent)) {
            $summary['competency_rate'] = self::rate($counts->competent,$counts->competent + $counts->not_yet_competent);
        }
        if (isset($counts->cohort)) {
            $summary['completion_rate'] = self::rate($counts->completed,$counts->cohort);
        }
        if (isset($counts->passed)) {
            $summary['graded_rate'] = self::rate($counts->passed + $counts->failed,$counts->records);
        }
        return $summary;
    }

    public function build(string $key,array $filters,array $controls): array
    {
        [$title,$description,$fields,,$dimensions] = ReportScope::catalog()[$key];
        $columns = explode(' ',$fields);
        $groups = explode(' ',$dimensions);
        $group = $controls['group'] ?? null;
        $query = $this->records->query($key,$filters);
        $term = $controls['q'] ?? '';
        if ($term !== '') {
            $query->where(function ($builder) use ($columns,$term) {
                foreach ($columns as $name) {
                    $builder->orWhere($name,'like','%'.addcslashes($term, '\\%_').'%');
                }
            });
        }
        $summary = self::summary($this->totals($query,$key)->first());
        if ($group) {
            $query = DB::query()->fromSub($this->totals($query,$key,$group),'summary');
            $columns = ['category', ...array_keys(array_filter($summary,'is_numeric'))];
        } else {
            $query->select($columns);
        }
        $sort = in_array($controls['sort'] ?? '', $columns, true) ? $controls['sort'] : ($group ? 'records' : 'record_id');
        $direction = $controls['direction'] ?? 'desc';
        $query->orderBy($sort,$direction)->orderBy($group ? 'category' : 'record_id');
        if (!$group && $key === 'activity') {
            $query->orderBy('event');
        }
        if (in_array($key,['documents','classification'])) {
            $query->when(!$group,fn($q) => $q->orderBy('selection_id'));
            $description .= ' Records count selections. Learners count distinct people.';
        }
        if ($key === 'students') {
            $description .= ' Age as of '.(ReportScope::dates($filters)[1] ?? today()->toDateString()).'.';
        }
        return compact('title','description','query','columns','summary','groups','group','sort','direction');
    }
}
