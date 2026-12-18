<?php

namespace Tests\Feature;

use App\Exports\ReportValueBinder;
use App\Models\User;
use App\Services\Reporting\Records;
use App\Services\Reporting\ReportScope;
use App\Services\Reporting\ReportTable;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class InstitutionalReportsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'reports_test', 'database.connections.reports_test' =>
            ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
        DB::statement('CREATE TABLE roles (id INTEGER PRIMARY KEY, name TEXT)');
        DB::statement("INSERT INTO roles VALUES (1,'admin'),(4,'student')");
        DB::statement('CREATE TABLE qualification (id INTEGER PRIMARY KEY, qual_description TEXT, qual_code TEXT, nc_type TEXT, qual_status INTEGER)');
        DB::statement("INSERT INTO qualification VALUES (1,'Alpha','A0','II',1),(2,'Bravo','B1','II',1),(3,'Charlie','C0','II',0)");
        $this->actingAs((new User)->forceFill(['id'=>1,'roles_id'=>1,'fname'=>'Test']));
    }

    public function test_admin_only_routes(): void
    {
        $this->actingAs((new User)->forceFill(['id'=>2,'roles_id'=>4]));
        foreach (['dashboard','dashboard/analytics','dashboard/operations','reports','reports/explore/qualifications',
            'reports/explore/qualifications/pdf','reports/explore/qualifications/excel',
            'reports/explore/qualifications/csv','reports/explore/qualifications/print'] as $path) {
            $this->get('/admin/'.$path)->assertForbidden();
        }
    }

    public function test_filters_apply_to_exports(): void
    {
        $url = '/admin/reports/explore/qualifications/';
        $scope = '?status=Active&q=0';
        $this->get($url.'print'.$scope)->assertOk()->assertSee('Alpha')->assertDontSee('Bravo')->assertDontSee('Charlie');
        $csv = $this->get($url.'csv'.$scope)->assertOk()->streamedContent();
        $this->assertStringContainsString('Alpha',$csv);
        $this->assertStringNotContainsString('Bravo',$csv);
        $this->assertStringNotContainsString('Charlie',$csv);
        $file = $this->get($url.'excel'.$scope)->assertOk()->getFile()->getPathname();
        try {
            $sheet = IOFactory::load($file)->getActiveSheet();
            $this->assertSame('Alpha',$sheet->getCell('A6')->getValue());
            $this->assertSame('Records',$sheet->getCell('A7')->getValue());
        } finally {
            unlink($file);
        }
        $this->get($url.'pdf'.$scope)->assertOk()->assertHeader('Content-Type','application/pdf');
    }

    public function test_trainer_filter_only_scopes_assessor_workload(): void
    {
        $query = app(Records::class)->query('assessors', ['trainer'=>'7','assessor'=>'8']);
        $this->assertSame(['assessor_id'], array_column($query->wheres, 'column'));
        $this->assertContains('7', $query->getBindings());
    }

    public function test_groups_and_invalid_filters(): void
    {
        $this->getJson('/admin/reports/explore/qualifications?group=invalid')->assertUnprocessable();
        $this->getJson('/admin/reports/explore/qualifications?status=invalid')->assertUnprocessable();
        $data = app(ReportTable::class)->build('qualifications',[],['group'=>'status']);
        $this->assertEquals(3,$data['summary']['records']);
        $this->assertEquals(['Active'=>2,'Inactive'=>1],$data['query']->pluck('records','category')->all());
        $this->assertSame(['2026-01-01','2026-12-31'],ReportScope::dates(['year'=>'2026']));
        $this->assertSame('N/A',ReportTable::rate(0,0));
        $this->assertTrue(ReportValueBinder::unsafe(' =1+1'));
    }

    public function test_assessment_attempts_and_multi_selection_counts(): void
    {
        DB::statement('CREATE TABLE sample (learner_id INTEGER, gender TEXT, result TEXT, classification TEXT)');
        DB::statement("INSERT INTO sample VALUES (1,'Female','Competent','A'),(1,'Female','Not Yet Competent','B'),(2,'Male','Pending','A')");
        $table = app(ReportTable::class);
        $summary = ReportTable::summary($table->totals(DB::table('sample'),'assessments')->first());
        $this->assertEquals(1,$summary['assessed']);
        $this->assertSame('50.0%',$summary['competency_rate']);
        $totals = $table->totals(DB::table('sample'),'classification')->first();
        $this->assertEquals(3,$totals->records);
        $this->assertEquals(2,$totals->learners);
        $this->assertEquals(1,$totals->female);
    }
}

