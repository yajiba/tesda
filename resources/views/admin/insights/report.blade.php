<x-insights.shell :title="$title">
    <nav><a href="{{ route('admin.reports',$scope+['apply'=>1]) }}">Reports</a> / {{ $category }} / {{ $title }}</nav>
    <header class="ins-heading">
        <div><h1>{{ $title }}</h1><p>{{ $description }}</p></div>
        <div class="ins-actions">
            @foreach(['print'=>'Print preview','pdf'=>'PDF','excel'=>'Excel','csv'=>'CSV'] as $format=>$label)
                <a class="ins-button" href="{{ route('admin.insights.report',['report'=>$report,'format'=>$format]+$params) }}">{{ $label }}</a>
            @endforeach
        </div>
    </header>
    <section class="ins-card">
        <strong>{{ $scopeLabel }}</strong>
        <x-insights.filters :keys="$keys" :options="$options" :scope="$scope" :report="$report" :groups="$groups" />
    </section>
    <section class="ins-card">
        <div class="ins-totals">
            @foreach($summary as $key=>$value)
                <div><small>{{ App\Services\Reporting\ReportScope::title($key) }}</small><b>{{ is_numeric($value) ? number_format($value) : $value }}</b></div>
            @endforeach
        </div>
        @if(isset($summary['male']))<p>Male and female totals count distinct learners. Other or unspecified genders remain in the overall count.</p>@endif
        @if($group)<p>Grouped by {{ $headings['category'] }}. A learner may appear in multiple groups.</p>@endif
        <div class="ins-table" tabindex="0" role="region" aria-label="{{ $title }}">
            <table>
                <thead><tr>
                    @foreach($headings as $column=>$heading)
                        <th scope="col" @if($sort===$column) aria-sort="{{ $direction==='asc'?'ascending':'descending' }}" @endif>
                            <a href="{{ request()->url().'?'.http_build_query(array_merge($params,['sort'=>$column,'direction'=>$sort===$column && $direction==='asc'?'desc':'asc'])) }}">
                                {{ $heading }} {{ $sort===$column ? ($direction==='asc'?'↑':'↓'):'↕' }}
                            </a>
                        </th>
                    @endforeach
                </tr></thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            @foreach($columns as $column)
                                <td @class(['numeric'=>is_numeric($row->$column)])>{{ filled($row->$column) ? $row->$column : 'N/A' }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($columns) }}">No records match the selected filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="ins-line">
            <span>Showing {{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} of {{ number_format($rows->total()) }} {{ $group?'groups':'records' }}</span>
            <nav class="ins-actions" aria-label="Report pages">
                @if($rows->previousPageUrl())<a class="ins-button" href="{{ $rows->previousPageUrl() }}">Previous</a>@endif
                @if($rows->nextPageUrl())<a class="ins-button" href="{{ $rows->nextPageUrl() }}">Next</a>@endif
            </nav>
        </div>
        <small>Generated {{ $generated }}</small>
    </section>
</x-insights.shell>
