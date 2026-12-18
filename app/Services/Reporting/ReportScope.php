<?php

namespace App\Services\Reporting;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReportScope
{
    public const GLOBAL_KEYS = 'sy semester year from_date to_date qualification diploma batch scholarship delivery';
    public const DATES = ['from_date', 'to_date'];

    public static function catalog(): array
    {
        return array_merge(...array_values(config('reports.categories')));
    }

    public static function keys(string $report): array
    {
        return explode(' ', $report === 'overview' ? self::GLOBAL_KEYS : self::catalog()[$report][3]);
    }

    public static function working(): array
    {
        $row = DB::table('working_sem_sy')->where('user_id', auth()->id())->orderByDesc('id')->first();
        return array_filter(['sy' => $row?->w_sy, 'semester' => $row?->w_semester]);
    }

    public static function options(array $keys): array
    {
        $lists = [];
        foreach (array_diff($keys, self::DATES) as $key) {
            $lists[$key] = match ($key) {
                'sy', 'semester' => self::terms($key),
                'year' => self::years(),
                'qualification' => DB::table('qualification')->orderBy('qual_description')->pluck('qual_description', 'id'),
                'diploma' => DB::table('diploma')->orderBy('name')->pluck('name', 'id'),
                'batch' => DB::table('trainer_qualifications as b')->join('qualification as q', 'q.id', '=', 'b.qualificationID')
                    ->orderByDesc('b.id')->selectRaw("b.id, concat_ws(' · ', concat('#', b.id), q.qual_code, b.date_started) label")->pluck('label', 'id'),
                'trainer', 'assessor' => DB::table('users')->where('roles_id', $key === 'trainer' ? 5 : 6)
                    ->orderBy('lname')->selectRaw("id, concat_ws(', ',lname,fname) label")->pluck('label','id'),
                'gender' => self::distinct('user_profile','gender'),
                'document' => self::distinct('requested_documents','doc_type'),
                'scholarship' => self::distinct('qualification_enrollee','scholarship'),
                'delivery' => self::distinct('trainer_qualifications','category'),
                'status', 'enrollment_status' => ['Active','Inactive'],
                'training_status' => ['Active','Completed','Inactive'],
                'phase' => ['Upcoming','Ongoing','Completed','Active','Past finish date'],
                'outcome' => ['Passed','Failed','Incomplete','Pending','Unclassified'],
                'result' => ['Competent','Not Yet Competent','Pending','Unverified'],
                'request_status' => ['Pending','Approved','Claimed','Disapproved'],
                'user_request_status' => ['Pending','Approved','Disapproved','Unknown'],
            };
            if (is_array($lists[$key])) {
                $lists[$key] = array_combine($lists[$key], $lists[$key]);
            } else {
                $lists[$key] = $lists[$key]->all();
            }
        }
        return $lists;
    }

    private static function distinct(string $table, string $column)
    {
        return DB::table($table)->whereNotNull($column)->where($column, '<>', '')
            ->distinct()->orderBy($column)->pluck($column, $column);
    }

    private static function terms(string $key)
    {
        $query = DB::table('working_sem_sy')->select("w_$key as term")
            ->union(DB::table('advising')->select("adv_$key"))
            ->union(DB::table('curriculum_subject_offering')->select($key))
            ->union(DB::table('credited_subjects')->select($key));
        if ($key === 'sy') {
            $query->union(DB::table('trainer_qualifications')->select('sy'));
        }
        return DB::query()->fromSub($query, 'terms')->where('term', '<>', '')->orderByDesc('term')->pluck('term', 'term');
    }

    private static function years()
    {
        $query = DB::table('users')->selectRaw('year(created_at) as yr');
        foreach (['qualification_enrollee','requested_documents','qualification_enrollee_assessor','advising_enrolled_subjects',
            'credited_subjects','dop_request','trainer_qualifications','subject_completions'] as $table) {
            $query->union(DB::table($table)->selectRaw('year(created_at)'));
        }
        foreach (['date_started','date_finished','date_assessment'] as $column) {
            $query->union(DB::table('trainer_qualifications')->selectRaw("year($column)"));
        }
        foreach (['trainer_assessor_nttc','trainer_assessor_tmc','assess_qualifications'] as $table) {
            $query->union(DB::table($table)->selectRaw($table === 'assess_qualifications' ? 'year(date_expiry)' : 'year(valid_until)'));
        }
        return DB::query()->fromSub($query, 'years')->where('yr', '>', 0)->orderByDesc('yr')->pluck('yr', 'yr');
    }

    public static function validate(Request $request, array $options, bool $dates = true): array
    {
        $rules = $dates ? [
            'from_date' => ['nullable','date_format:Y-m-d'],
            'to_date' => array_filter(['nullable','date_format:Y-m-d', $request->filled('from_date') ? 'after_or_equal:from_date' : null]),
        ] : [];
        foreach ($options as $key => $choices) {
            $rules[$key] = ['nullable', 'string', Rule::in(array_keys($choices))];
        }
        $values = array_filter($request->validate($rules), fn ($v) => $v !== null && $v !== '');
        if (isset($values['year'])) {
            foreach (self::DATES as $key) {
                if (isset($values[$key]) && substr($values[$key], 0, 4) !== $values['year']) {
                    throw \Illuminate\Validation\ValidationException::withMessages([$key => 'Choose dates within the selected calendar year or clear the year.']);
                }
            }
        }
        return $values;
    }

    public static function dates(array $filters): array
    {
        $year = $filters['year'] ?? null;
        return [$filters['from_date'] ?? ($year ? "$year-01-01" : null),
            $filters['to_date'] ?? ($year ? "$year-12-31" : null)];
    }

    public static function link(string $report, array $filters, array $extra = []): string
    {
        return route('admin.insights.report', ['report' => $report] + $extra + Arr::only($filters, self::keys($report)));
    }

    public static function labels(array $filters, array $options): string
    {
        $items = [];
        foreach ($filters as $key => $value) {
            $items[] = self::title($key).' · '.($options[$key][$value] ?? $value);
        }
        return implode(' / ', $items) ?: 'All available records';
    }

    public static function title(string $key): string
    {
        return ['sy' => 'Academic year', 'delivery' => 'Training category', 'from_date' => 'From', 'to_date' => 'Through',
            'gender' => 'Gender', 'q' => 'Search', 'age' => 'Age group', 'training_status' => 'Training status',
            'enrolled' => 'Enrollment date', 'registered' => 'Registered', 'assignments' => 'Assignments',
            'claim_date' => 'Claim date', 'education' => 'Educational attainment'][$key] ?? ucfirst(str_replace('_', ' ', $key));
    }
}
