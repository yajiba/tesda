<?php

namespace App\Services\Reporting;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class Records
{
    public const FINAL_RESULTS = ['Competent','Not Yet Competent'];
    private const PERSON = "u.id as learner_id, concat_ws(' ',u.fname,nullif(u.mname,''),u.lname,u.ext) as learner,
        coalesce(nullif(trim(p.gender),''),'Unspecified') gender";
    private const BATCH = "b.id as batch, b.sy, b.qualificationID as qualification_id, q.qual_description as qualification,
        b.trainerID as trainer_id, concat_ws(' ',t.fname,t.lname) trainer, b.category delivery,
        b.date_started starts, b.date_finished finishes, b.date_assessment assessment_date";
    private const PHASE = "case when b.tq_status=0 then 'Completed' when b.tq_status<>1 then 'Unclassified'
        when b.date_started>curdate() then 'Upcoming' when b.date_finished<curdate() then 'Past finish date'
        when curdate() between b.date_started and b.date_finished then 'Ongoing' else 'Active' end";
    private const GRADE = "case when e.grade is null or e.grade=0 then 'Pending' when e.grade=1000 then 'Incomplete'
        when e.grade between 75 and 100 then 'Passed' when e.grade>0 and e.grade<75 then 'Failed' else 'Unclassified' end";

    public function query(string $report, array $filters = []): Builder
    {
        $filters = Arr::only($filters, ReportScope::keys($report));
        [$from,$to] = ReportScope::dates($filters);
        $source = match ($report) {
            'active' => $this->withStudent($this->activeEnrollments($filters),'active.learner_id')
                ->selectRaw(self::PERSON.',u.id record_id'),
            'students','classification','documents','remarks','unenrolled' => $this->profiles($report,$filters),
            'training','scholars','unfunded','graduates','awaiting','assessments','finalized','scholar-results' => $this->training($report),
            'enrollments','grades','completion','returning' => $this->academic($report),
            'batches','schedule' => $this->batches($report),
            'trainers','assessors' => $this->staff($report,$filters),
            'programs' => DB::table('diploma')->selectRaw("id record_id, name diploma, pqf_level level, case status when 1 then 'Active' when 0 then 'Inactive' end status"),
            'qualifications' => DB::table('qualification')->selectRaw("id record_id, qual_description qualification, qual_code code, nc_type level, case qual_status when 1 then 'Active' when 0 then 'Inactive' end status"),
            'teaching' => DB::table('curriculum_subject_offering as o')->join('users as t','t.id','=','o.trainerID')
                ->join('diploma_curriculum as dc','dc.id','=','o.diplomaCurriculumID')->join('diploma as d','d.id','=','dc.diplomaID')
                ->join('subjects as s','s.id','=','o.subjectID')->where('o.status',1)
                ->selectRaw("o.id record_id, o.trainerID trainer_id, concat_ws(' ',t.fname,t.lname) trainer,
                    d.id diploma_id, d.name diploma, s.subj_description subject, o.section, o.semester, o.sy"),
            'accreditation' => DB::table('assess_qualifications as a')->join('users as u','u.id','=','a.assessorID')
                ->join('qualification as q','q.id','=','a.qualificationID')->where('a.aq_status',1)
                ->selectRaw("a.id record_id,u.id assessor_id,concat_ws(' ',u.fname,u.lname) assessor,q.id qualification_id,
                    q.qual_description qualification,a.date_expiry expires,a.date_expiry event_date"),
            'credentials' => $this->certificates('nttc','trainer_assessor_ID')->unionAll($this->certificates('tmc','trainer_assessor_tmcID')),
            'credits' => $this->withStudent(DB::table('credited_subjects as c'),'c.user_id')->join('subjects as s','s.id','=','c.subjectID')
                ->where('c.status',1)->selectRaw(self::PERSON.", c.id record_id, s.subj_description subject,
                    c.grade, c.source, c.semester, c.sy, c.created_at recorded, c.created_at event_date"),
            'requests' => $this->withStudent(DB::table('requested_documents as r'),'r.user_id')
                ->selectRaw(self::PERSON.", r.id record_id,r.doc_type document,r.created_at requested,r.created_at event_date,r.date_claim claim_date,
                    case r.status when 1 then 'Pending' when 2 then 'Approved' when 3 then 'Claimed' when 0 then 'Disapproved' else 'Unknown' end request_status"),
            'user-requests' => DB::table('dop_request')->selectRaw("id record_id,id reference,account_type,created_at requested,created_at event_date,
                case status when 1 then 'Pending' when 2 then 'Approved' when 0 then 'Disapproved' else 'Unknown' end status"),
            'activity' => $this->activity(),
        };
        $query = DB::query()->fromSub($source, 'records');
        if (in_array($report,['trainers','assessors'])) {
            // Assignment filters already apply within staff(). The outer directory
            // only exposes its own staff ID and account status.
            $filters = Arr::only($filters, ['status', $report === 'trainers' ? 'trainer' : 'assessor']);
            $from = $to = null;
        }
        if (in_array($report,['unenrolled','active'])) {
            $filters = Arr::only($filters,['gender']);
            $from = $to = null;
        }
        if ($from) {
            $query->where('event_date','>=',$from);
        }
        if ($to) {
            $query->where('event_date','<',\Carbon\Carbon::parse($to)->addDay()->toDateString());
        }
        foreach (Arr::except($filters,['year','from_date','to_date']) as $key => $value) {
            $column = in_array($key,['qualification','diploma','trainer','assessor']) ? $key.'_id' : $key;
            $query->where($column === 'user_request_status' ? 'status' : $column,$value);
        }
        return $query;
    }

    private function withStudent(Builder $query, string $foreign): Builder
    {
        return $query->join('users as u','u.id','=',$foreign)->where('u.roles_id',4)
            ->leftJoin('user_profile as p','p.user_id','=','u.id');
    }

    private function profiles(string $report, array $filters): Builder
    {
        $date = ReportScope::dates($filters)[1] ?? today()->toDateString();
        $query = DB::table('users as u')->leftJoin('user_profile as p','p.user_id','=','u.id')
            ->where('u.roles_id',4)->where('u.status',1)
            ->selectRaw(self::PERSON.", u.id record_id,u.created_at registered,u.created_at event_date,
                p.add_city municipality,p.add_province province,p.add_region region,p.educational_att education,p.civil_status,
                case when p.birthdate is null or year(p.birthdate)=0 or p.birthdate>? then 'Unspecified'
                     when timestampdiff(year,p.birthdate,?)<18 then 'Under 18'
                     when timestampdiff(year,p.birthdate,?)<25 then '18–24'
                     when timestampdiff(year,p.birthdate,?)<35 then '25–34'
                     when timestampdiff(year,p.birthdate,?)<45 then '35–44'
                     when timestampdiff(year,p.birthdate,?)<55 then '45–54' else '55+' end age",array_fill(0,6,$date));
        if ($report === 'remarks') {
            $query->addSelect('p.remarks')->whereRaw("trim(p.remarks) <> ''");
        }
        if ($report === 'unenrolled') {
            $query->whereNotIn('u.id', $this->activeEnrollments($filters)->select('learner_id'));
        }
        if (in_array($report,['classification','documents'])) {
            [$table,$field,$label] = $report === 'documents'
                ? ['documents','submitted_documents','document'] : ['classifications','classifications','classification'];
            // Both JSON string IDs and numeric IDs exist in historical imports.
            $ids = "if(json_valid(p.$field),p.$field,'[]')";
            $query->crossJoin("$table as item")->addSelect("item.name as $label", 'item.id as selection_id')
                ->whereRaw("(json_contains($ids,json_quote(cast(item.id as char))) or json_contains($ids,cast(item.id as char)))");
        }
        return $query;
    }

    public function activeEnrollments(array $filters): Builder
    {
        $diploma = $this->query('enrollments',$filters)->where('enrollment_status','Active')->select('learner_id');
        $training = $this->query('training',$filters)->where('training_status','Active')->select('learner_id');
        return DB::query()->fromSub($diploma->union($training),'active');
    }

    private function batchSource(): Builder
    {
        return DB::table('trainer_qualifications as b')->join('qualification as q','q.id','=','b.qualificationID')
            ->leftJoin('users as t','t.id','=','b.trainerID')->selectRaw(self::BATCH.', '.self::PHASE.' phase');
    }

    private function batches(string $report): Builder
    {
        $query = $this->batchSource()->addSelect('b.id as record_id');
        return $report === 'schedule' ? $query->whereNotNull('b.date_assessment')->addSelect('b.date_assessment as event_date')
            : $query->addSelect('b.date_started as event_date');
    }

    private function training(string $report): Builder
    {
        $query = $this->withStudent($this->batchSource()->join('qualification_enrollee as e','e.trainer_qualID','=','b.id'),'e.user_id')
            ->selectRaw(self::PERSON.", e.id enrollee_id, e.scholarship, e.created_at enrolled,
                case e.qe_status when 1 then 'Active' when 2 then 'Completed' when 0 then 'Inactive' else 'Unknown' end training_status");
        if (in_array($report,['scholars','scholar-results'])) {
            $query->whereRaw("trim(e.scholarship) <> ''");
        }
        if ($report === 'unfunded') {
            $query->whereRaw("coalesce(trim(e.scholarship),'') = ''");
        }
        if (in_array($report,['assessments','finalized','scholar-results'])) {
            return $this->attempts($query,$report);
        }
        if ($report === 'awaiting') {
            $query->whereNotExists(fn ($q) => $q->from('qualification_enrollee_assessor as a')
                ->whereColumn('a.qual_enrollee_id','e.id')->where('a.qual_enrollee_status',1));
        }
        $query->addSelect('e.id as record_id');
        return in_array($report,['graduates','awaiting'])
            ? $query->where('e.qe_status',2)->addSelect('b.date_finished as event_date')
            : $query->addSelect('e.created_at as event_date');
    }

    private function attempts(Builder $query, string $report): Builder
    {
        $required = DB::table('qualification_competencies')->where('comp_status',1)
            ->selectRaw('qual_id,count(*) needed')->groupBy('qual_id');
        $marks = DB::table('qualification_enrollee_assessor_grades as g')
            ->join('qualification_competencies as c','c.id','=','g.qual_comp_id')->where('c.comp_status',1)
            ->selectRaw("g.qual_enrollee_assessor_id attempt,c.qual_id,count(*) entries,
                count(distinct case when g.remarks in ('Competent','Not Yet Competent') then c.id end) graded,
                sum(g.remarks='Not Yet Competent') failed")
            ->groupBy('g.qual_enrollee_assessor_id','c.qual_id');
        $result = "case when req.needed is null or m.entries>req.needed then 'Unverified'
            when coalesce(m.graded,0)<req.needed then 'Pending'
            when m.failed>0 then 'Not Yet Competent' else 'Competent' end";
        $query->join('qualification_enrollee_assessor as a','a.qual_enrollee_id','=','e.id')
            ->where('a.qual_enrollee_status',1)->whereIn('e.qe_status',[1,2])
            ->leftJoin('users as assessor','assessor.id','=','a.assessor_id')
            ->leftJoinSub($required,'req','req.qual_id','=','q.id')
            ->leftJoinSub($marks,'m',fn ($join) => $join->on('m.attempt','=','a.id')->on('m.qual_id','=','q.id'))
            ->selectRaw("a.id record_id,a.created_at event_date,a.created_at assigned,a.assessor_id,
                concat_ws(' ',assessor.fname,assessor.lname) assessor,coalesce(m.graded,0) graded,$result result");
        if ($report === 'finalized') {
            $query->whereRaw("($result) in ('Competent','Not Yet Competent')");
        }
        return $query;
    }

    private function academic(string $report): Builder
    {
        $query = $this->withStudent(DB::table('advising_enrolled_subjects as e')
            ->join('advising as a','a.id','=','e.advisingID'),'a.user_id')
            ->join('diploma as d','d.id','=','a.diplomaID')
            ->join('curriculum_subject_offering as o','o.id','=','e.subjectOfferingID')
            ->join('subjects as s','s.id','=','o.subjectID')->leftJoin('users as t','t.id','=','o.trainerID')
            ->selectRaw(self::PERSON.",a.adv_semester semester,a.adv_sy sy,d.id diploma_id,d.name diploma,
                s.subj_description subject,o.trainerID trainer_id,concat_ws(' ',t.fname,t.lname) trainer,
                e.grade,e.created_at enrolled,case when e.status=1 and a.status=1 then 'Active' else 'Inactive' end enrollment_status,"
                .self::GRADE.' outcome');
        if ($report === 'completion') {
            return $query->join('subject_completions as c','c.advisingEnrolledSubjectsID','=','e.id')
                ->selectRaw('c.id record_id,c.completionType action,c.previousGrade previous,c.compliedGrade complied,c.date completed,c.date event_date');
        }
        if ($report === 'returning') {
            $query->where('a.status',1)->where('e.status',1)->whereExists(fn ($q) => $q->from('advising as prev')
                ->join('advising_enrolled_subjects as prior','prior.advisingID','=','prev.id')
                ->whereColumn('prev.user_id','a.user_id')->whereColumn('prior.created_at','<','e.created_at')
                ->where('prior.status',1)->where('prev.status',1)->whereRaw('(prev.adv_sy<>a.adv_sy or prev.adv_semester<>a.adv_semester)'));
        }
        return $query->selectRaw('e.id record_id,e.created_at event_date');
    }

    private function staff(string $report, array $filters): Builder
    {
        $trainer = $report === 'trainers';
        $key = $trainer ? 'trainer' : 'assessor';
        $work = $this->query($trainer ? 'batches' : 'assessments',$filters)
            ->selectRaw("{$key}_id staff_id,count(*) assignments")->groupBy($key.'_id');
        if ($trainer) {
            $work->where('phase','Ongoing');
        }
        return DB::table('users as u')->where('u.roles_id',$trainer ? 5 : 6)
            ->leftJoinSub($work,'work','work.staff_id','=','u.id')
            ->selectRaw("u.id record_id,u.id {$key}_id,concat_ws(' ',u.fname,u.lname) $key,
                case u.status when 1 then 'Active' when 0 then 'Inactive' else 'Other' end status,coalesce(work.assignments,0) assignments");
    }

    private function certificates(string $type,string $key): Builder
    {
        return DB::table("trainer_assessor_$type as c")->join('users as u','u.id','=',"c.$key")->where('c.ta_status',1)
            ->selectRaw("c.id record_id, concat_ws(' ',u.fname,u.lname) person, c.owner_type owner,
                upper('$type') credential,c.valid_until expires,c.valid_until event_date");
    }

    private function activity(): Builder
    {
        $query = DB::table('users')->where('roles_id',4)->where('status',1)->whereNotNull('created_at')
            ->selectRaw("id record_id,id reference,created_at recorded,created_at event_date,'Student registered' event,null actor");
        foreach (['qualification_enrollee'=>'Training enrollment recorded','advising_enrolled_subjects'=>'Subject enrollment recorded',
            'qualification_enrollee_assessor'=>'Assessor assigned','requested_documents'=>'Document requested',
            'subject_completions'=>'Subject completion recorded','credited_subjects'=>'Subject credited'] as $table => $event) {
            $part = DB::table("$table as r")->whereNotNull('r.created_at');
            $author = ['subject_completions'=>'adminID','credited_subjects'=>'processed_by'][$table] ?? null;
            if ($author) {
                $part->leftJoin('users as actor','actor.id','=',"r.$author");
            }
            $query->unionAll($part->selectRaw("r.id,r.id,r.created_at,r.created_at,?,".
                ($author ? "concat_ws(' ',actor.fname,actor.lname)" : 'null'),[$event]));
        }
        return $query;
    }
}
