<?php

namespace App\Services\Reporting;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class Overview
{
    public function __construct(private Records $records,private ReportTable $table) {}

    public function primary(array $scope): array
    {
        $link = fn ($key,$extra=[]) => ReportScope::link($key,$scope,$extra);
        $query = fn ($key) => $this->records->query($key,$scope);
        [$from, $to] = ReportScope::dates($scope);
        $period = $from || $to ? 'in date range' : 'this month';
        if (!$from && !$to) {
            $from = today()->startOfMonth()->toDateString();
            $to = today()->endOfMonth()->toDateString();
        }
        $until = $to ? \Carbon\Carbon::parse($to)->addDay()->toDateString() : null;
        $students = $this->records->query('students')->selectRaw('count(distinct learner_id) total,
            count(distinct case when (? is null or registered>=?) and (? is null or registered<?)
                then learner_id end) recent', [$from, $from, $until, $until])->first();
        $trainers = $this->table->totals($query('trainers')->where('status','Active'),'trainers')->first();
        $batches = $query('batches')->where('phase','Ongoing')->select('batch');
        $ongoing = $query('training')->where('training_status','Active')->where('phase','Ongoing')->distinct()->count('learner_id');
        $graduates = $query('graduates')->distinct()->count('learner_id');
        $training = $this->table->totals($query('training'),'training')->first();
        $completion = ReportTable::rate($training->completed,$training->cohort);
        $assessed = $this->table->totals($query('assessments'),'assessments')->first();
        $valid = $assessed->competent + $assessed->not_yet_competent;
        $programs = $query('programs')->where('status','Active')->count();
        $qualifications = $query('qualifications')->where('status','Active')->count();
        $cards = [
            ['Registered students',$students->total,"Active accounts · $students->recent new $period",'user-graduate',ReportScope::link('students',[])],
            ['Active enrollees',$query('active')->count(),'Distinct learners · selected scope','user-check',$link('active')],
            ['Active trainers',$trainers->records,"Current · $trainers->assigned_staff with ongoing batches",'chalkboard-teacher',$link('trainers',['status'=>'Active'])],
            ['Active qualifications',$qualifications,"Current · $programs active diplomas",'book-open',$link('qualifications',['status'=>'Active'])],
            ['Ongoing batches',$batches->count(),"Today · $ongoing active trainees by enrollment date",'calendar-alt',$link('batches',['phase'=>'Ongoing'])],
            ['Training graduates',$graduates,"By batch finish · enrollment cohort $completion complete",'graduation-cap',$link('graduates')],
            ['Assessed learners',$assessed->assessed,"$valid finalized of $assessed->records assignments",'clipboard-check',$link('finalized')],
            ['Competency rate',ReportTable::rate($assessed->competent,$valid),"$assessed->competent competent / $valid finalized",'award',$link('finalized',['group'=>'result'])],
        ];

        $requests = $query('requests')->selectRaw('request_status,count(*) n')->groupBy('request_status')->pluck('n','request_status');
        $items = [
            ['Pending documents',$requests['Pending'] ?? 0,$link('requests',['request_status'=>'Pending'])],
            ['Awaiting collection',$requests['Approved'] ?? 0,$link('requests',['request_status'=>'Approved'])],
            ['Pending user requests',$query('user-requests')->where('status','Pending')->count(),$link('user-requests',['user_request_status'=>'Pending'])],
            ['Results pending',$assessed->pending,$link('assessments',['result'=>'Pending'])],
            ['Unverified results',$assessed->unverified,$link('assessments',['result'=>'Unverified'])],
            ['Without assessment assignment',$query('awaiting')->count(),$link('awaiting')],
            ['Pending grades',$query('grades')->where('enrollment_status','Active')->where('outcome','Pending')->count(),
                $link('grades',['enrollment_status'=>'Active','outcome'=>'Pending'])],
            ['Requirement notes',$query('remarks')->count(),$link('remarks')],
            ['Without active enrollment',$query('unenrolled')->count(),$link('unenrolled')],
        ];
        $attention = array_filter($items,fn ($item) => $item[1]>0);
        return compact('cards','attention');
    }

    private function chart(string $title,string $key,string $group,array $scope,string $measure='records',int $limit=6,?object $totals=null): array
    {
        $source = $this->records->query($key,$scope);
        $totals ??= $this->table->totals($source,$key)->first();
        $denominator = $totals->$measure;
        $rows = $this->table->totals($source,$key,$group)->orderByDesc($measure)->orderBy('category')->limit($limit)->get();
        $summary = "$denominator ".($measure==='learners' ? 'unique learners' : 'records');
        if ($key === 'classification') {
            $summary .= " · $totals->records selections · multiple answers";
        }
        if ($key === 'assessments') {
            $valid = $totals->competent + $totals->not_yet_competent;
            $summary .= ' · '.ReportTable::rate($totals->competent,$valid)." competent ($totals->competent/$valid finalized)";
        }
        if ($key === 'grades') {
            $summary .= " · $totals->deficiencies learners with failed or incomplete subjects";
        }
        $link = ReportScope::link($key,$scope,['group'=>$group]);
        return compact('title','measure','denominator','rows','link','summary');
    }

    public function analytics(array $scope): array
    {
        $charts = [];
        $training = $this->table->totals($this->records->query('training',$scope),'training')->first();
        foreach ([
            ['Training enrollment status','training','training_status'],
            ['Assessment results','assessments','result'],
            ['Top qualifications','training','qualification','learners'],
            ['Scholarship beneficiaries','scholars','scholarship','learners'],
            ['Diploma enrollment','enrollments','diploma','learners'],
            ['Diploma grades','grades','outcome'],
            ['Training categories','training','delivery'],
            ['Document requests','requests','request_status'],
        ] as $spec) {
            $charts[] = $this->chart($spec[0],$spec[1],$spec[2],$scope,$spec[3] ?? 'records',6,$spec[1] === 'training' ? $training : null);
        }
        $trend = $this->trend($scope);
        return compact('charts','trend');
    }

    private function trend(array $scope): array
    {
        [$from,$to] = ReportScope::dates($scope);
        $end = $to ? \Carbon\Carbon::parse($to) : today();
        if (!$to && $from && $from > $end->toDateString()) {
            $end = \Carbon\Carbon::parse($from)->endOfMonth();
        }
        $start = $end->copy()->startOfMonth()->subMonths(11);
        if ($from && $from>$start->toDateString()) {
            $start = \Carbon\Carbon::parse($from);
        }
        $filters = array_merge($scope,['from_date'=>$start->toDateString(),'to_date'=>$end->toDateString()]);
        $months = [];
        for ($cursor=$start->copy()->startOfMonth(); $cursor<=$end; $cursor->addMonth()) {
            $months[$cursor->format('Y-m')] = [0,0,0];
        }
        $events = null;
        foreach (['students','enrollments','training'] as $key) {
            $part = $this->records->query($key,$filters)->selectRaw("date_format(event_date,'%Y-%m') period,learner_id,? registration",[(int)($key==='students')]);
            $events = $events ? $events->unionAll($part) : $part;
        }
        $rows = DB::query()->fromSub($events,'events')->selectRaw('period,sum(registration) registrations,
            count(case when registration=0 then 1 end) transactions,
            count(distinct case when registration=0 then learner_id end) learners')->groupBy('period')->get();
        foreach ($rows as $row) {
            $months[$row->period] = [$row->registrations,$row->transactions,$row->learners];
        }
        return ['months'=>$months,'max'=>max(array_map('max',$months) ?: [0]),'from'=>$filters['from_date'],'to'=>$filters['to_date']];
    }

    public function operations(array $scope): array
    {
        $staff = [];
        foreach (['trainers','assessors'] as $key) {
            $staff[$key] = $this->records->query($key,$scope)->selectRaw("count(*) total,
                count(case when status='Active' then 1 end) active,count(case when status='Inactive' then 1 end) inactive,
                count(case when status='Active' and assignments>0 then 1 end) assigned,coalesce(sum(assignments),0) workload")->first();
        }
        $events = collect();
        foreach (['starts'=>'Training starts','finishes'=>'Training finishes','assessment_date'=>'Assessment'] as $field=>$type) {
            $key = $field==='assessment_date' ? 'schedule' : 'batches';
            $query = $this->records->query($key,$scope)->where($field,'>=',today()->toDateString());
            if ($key==='batches') {
                $query->where('phase','<>','Completed');
            }
            foreach ($query->orderBy($field)->limit(5)->get(['batch','qualification',$field]) as $row) {
                $events->push(['date'=>$row->$field,'label'=>"$type · $row->qualification #$row->batch",
                    'link'=>ReportScope::link($key,$scope,['batch'=>$row->batch])]);
            }
        }
        foreach (['credentials'=>'Certificate expiry','accreditation'=>'Accreditation expiry'] as $key=>$type) {
            $query = $this->records->query($key,$scope)->whereBetween('expires',[today(),today()->addDays(60)]);
            foreach ($query->orderBy('expires')->limit(5)->get() as $row) {
                $events->push(['date'=>$row->expires,'label'=>$type.' · '.($row->qualification ?? $row->credential),
                    'link'=>ReportScope::link($key,Arr::except($scope,['year']),['from_date'=>$row->expires,'to_date'=>$row->expires])]);
            }
        }
        $events = $events->sortBy('date')->take(6);
        $activity = $this->records->query('activity',$scope)->latest('recorded')->limit(6)->get();
        $demographics = [];
        $students = $this->table->totals($this->records->query('students',$scope),'students')->first();
        foreach (['gender','age','education','civil_status','classification','municipality'] as $group) {
            $key = $group==='classification' ? $group : 'students';
            $demographics[] = $this->chart(ReportScope::title($group),$key,$group,$scope,'learners',5,$key === 'students' ? $students : null);
        }
        $reference = ReportScope::dates($scope)[1] ?? today()->toDateString();
        return compact('staff','events','activity','demographics','reference');
    }
}
