<x-insights.shell title="Reports Center">
    <header class="ins-heading">
        <div><h1>Reports Center</h1><p>Browse institutional records and reporting templates.</p></div>
        <a class="ins-button" href="{{ route('admin.dashboard',$scope+['apply'=>1]) }}">Institutional Overview</a>
    </header>
    <div class="ins-card">
        <strong>{{ $scopeLabel }}</strong>
        <x-insights.filters :keys="$keys" :options="$options" :scope="$scope" />
        <p>Only applicable filters carry forward. Institutional templates use their own date or working-term controls.</p>
    </div>
    <label class="ins-find">Find a report
        <input type="search" id="ins-find" placeholder="Search by title, category or description">
    </label>
    <div class="ins-grid">
        @foreach(config('reports.categories') as $category=>$reports)
            <section class="ins-card" data-collection>
                <h2>{{ $category }}</h2>
                @foreach($reports as $key=>$definition)
                    <a class="ins-entry" data-entry href="{{ App\Services\Reporting\ReportScope::link($key,$scope) }}">
                        <strong>{{ $definition[0] }}</strong>
                        <small>{{ $definition[1] }}</small>
                    </a>
                @endforeach
                @if($category==='TESDA Reports')
                    @php([$start,$end]=App\Services\Reporting\ReportScope::dates($scope))
                    @foreach(config('reports.templates') as $key=>$label)
                        <a class="ins-entry" data-entry href="{{ route('admin.reports.'.$key.'.view',array_filter(['from_date'=>$start,'to_date'=>$end])) }}">
                            <strong>{{ $label }}</strong><small>Date range · gender breakdown · PDF and Excel</small>
                        </a>
                    @endforeach
                @endif
            </section>
        @endforeach
        <section class="ins-card" data-collection>
            <h2>Institutional downloads</h2>
            <p>Original formats · administrator’s working term where applicable</p>
            @foreach(config('reports.downloads') as $key=>$label)
                <div class="ins-line" data-entry>
                    <strong>{{ $label }}</strong>
                    <span class="ins-actions">
                        @foreach(['pdf'=>'PDF','excel'=>'Excel'] as $format=>$text)
                            <a aria-label="{{ $label }} {{ $text }}" href="{{ route('admin.reports.'.$key,$format) }}">{{ $text }}</a>
                        @endforeach
                    </span>
                </div>
            @endforeach
        </section>
    </div>
    <p id="ins-none" role="status" hidden>No matching reports. Try a broader search.</p>
</x-insights.shell>
