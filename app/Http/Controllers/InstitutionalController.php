<?php

namespace App\Http\Controllers;

use App\Exports\InstitutionalExport;
use App\Exports\ReportValueBinder;
use App\Services\Reporting\Overview;
use App\Services\Reporting\ReportScope;
use App\Services\Reporting\ReportTable;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class InstitutionalController extends Controller
{
    private function scope(Request $request,string $key,bool $defaults = false): array
    {
        $keys = ReportScope::keys($key);
        $options = ReportScope::options($keys);
        $scope = $defaults && !$request->hasAny([...$keys,'apply']) ? ReportScope::working()
            : ReportScope::validate($request,$options,in_array('from_date',$keys));
        $scopeLabel = ReportScope::labels($scope,$options);
        return compact('scope','keys','options','scopeLabel');
    }

    public function dashboard(Request $request, Overview $overview)
    {
        return $this->guard(function () use ($request,$overview) {
            $data = $this->scope($request,'overview',true);
            $data['generated'] = now()->format('M j, Y · H:i T');
            return response()->view('admin.dashboard',$data + $overview->primary($data['scope']));
        });
    }

    public function panel(Request $request,Overview $overview,string $panel)
    {
        return $this->guard(function () use ($request,$overview,$panel) {
            // Secondary requests validate only submitted identifiers and reuse the page scope.
            $keys = array_intersect(ReportScope::keys('overview'),array_keys($request->query()));
            $scope = ReportScope::validate($request,ReportScope::options($keys));
            $data = $panel === 'analytics' ? $overview->analytics($scope) : $overview->operations($scope);
            return response()->view("admin.insights.$panel",compact('scope') + $data);
        });
    }

    public function center(Request $request)
    {
        return $this->guard(function () use ($request) {
            return response()->view('admin.reports.index',$this->scope($request,'overview',true));
        });
    }

    public function report(Request $request,ReportTable $table,string $report,?string $format = null)
    {
        $definition = ReportScope::catalog()[$report] ?? null;
        abort_unless($definition,404);
        return $this->guard(function () use ($request,$table,$report,$format,$definition) {
            $data = $this->scope($request,$report);
            $controls = array_filter($request->validate([
                'q' => 'nullable|string|max:100',
                'group' => ['nullable','string',Rule::in(explode(' ',$definition[4]))],
                'direction' => 'nullable|in:asc,desc',
                'sort' => 'nullable|string|max:40',
                'size' => 'nullable|in:10,25,50,100',
                'page' => 'nullable|integer|min:1|max:1000000',
            ]),fn($value) => $value !== null);
            $data += $table->build($report,$data['scope'],$controls);
            $data['category'] = collect(config('reports.categories'))->search(fn($items) => isset($items[$report]));
            $data['report'] = $report;
            $data['params'] = $data['scope'] + Arr::except($controls,'page');
            $data['scopeLabel'] = ReportScope::labels($data['scope']+Arr::only($controls,['q','group']),$data['options']);
            $data['headings'] = array_combine($data['columns'],array_map([ReportScope::class,'title'],$data['columns']));
            if ($data['group']) {
                $data['headings']['category'] = ReportScope::title($data['group']);
            }
            $data['generated'] = now()->format('M j, Y · H:i T');
            $data['author'] = trim(auth()->user()->fname.' '.auth()->user()->lname);
            if ($format) {
                return $this->export($data,$format);
            }
            $size = (int) ($controls['size'] ?? 25);
            $page = (int) ($controls['page'] ?? 1);
            // Only grouped reports need a separate count of the displayed groups.
            $total = $data['group'] ? (clone $data['query'])->count() : $data['summary']['records'];
            $data['rows'] = new LengthAwarePaginator(
                $data['query']->forPage($page, $size)->get(), $total, $size, $page,
                ['path' => $request->url(), 'query' => $data['params']]
            );
            return response()->view('admin.insights.report',$data);
        });
    }

    private function export(array $data,string $format)
    {
        $name = $data['report'].'-'.today()->toDateString();
        if ($format==='excel') {
            config(['excel.value_binder.default'=>ReportValueBinder::class]);
            return Excel::download(new InstitutionalExport($data),"$name.xlsx");
        }
        if ($format==='csv') {
            return response()->streamDownload(function () use ($data) {
                $file = fopen('php://output','w');
                fwrite($file,"\xEF\xBB\xBF");
                fputcsv($file,array_values($data['headings']),',','"','');
                foreach ($data['query']->lazy(500) as $row) {
                    $values = array_map(fn ($key) => ReportValueBinder::unsafe($row->$key) ? "'".$row->$key : $row->$key,$data['columns']);
                    fputcsv($file,$values,',','"','');
                }
                fclose($file);
            },"$name.csv",['Content-Type'=>'text/csv; charset=UTF-8']);
        }
        $data['rows'] = $data['query']->lazy(500);
        $data['preview'] = $format==='print';
        if ($data['preview']) {
            return response()->view('admin.insights.print',$data);
        }
        $pdf = Pdf::loadView('admin.insights.print',$data)->setPaper('a4','landscape');
        $pdf->render();
        $pdf->getDomPDF()->getCanvas()->page_text(745,570,'Page {PAGE_NUM} / {PAGE_COUNT}','Helvetica',8);
        return $pdf->download("$name.pdf");
    }

    private function guard(callable $action)
    {
        try {
            $response = $action();
        } catch (ValidationException $e) {
            if (request()->expectsJson()) {
                throw $e;
            }
            $response = response()->view('admin.insights.error',['message'=>collect($e->errors())->flatten()->first()],422);
        } catch (Throwable $e) {
            report($e);
            $response = response()->view('admin.insights.error',['message'=>'The selected data could not be loaded. Please retry.'],503);
        }
        $response->headers->set('Cache-Control','private, no-store');
        return $response;
    }
}
