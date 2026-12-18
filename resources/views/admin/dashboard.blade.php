<x-insights.shell title="Institutional Overview">
    <header class="ins-heading">
        <div>
            <h1>Institutional Overview</h1>
            <p>Monitor enrollment, training, assessments, and institutional performance.</p>
        </div>
        <div class="ins-actions">
            <a class="ins-button" href="{{ request()->fullUrl() }}"><i class="fas fa-sync-alt" aria-hidden="true"></i>Refresh</a>
            <a class="ins-button primary" href="{{ route('admin.reports',$scope+['apply'=>1]) }}">Reports Center</a>
        </div>
    </header>
    <div class="ins-card">
        <header><strong>{{ $scopeLabel }}</strong><small>Updated {{ $generated }}</small></header>
        <x-insights.filters :keys="$keys" :options="$options" :scope="$scope" />
        <p>Term filters apply to diploma records. Training uses academic year only. Registrations and requests use calendar dates. Directory counts are current.</p>
    </div>
    <section class="ins-kpis" aria-label="Institutional indicators">
        @foreach($cards as [$label,$value,$note,$icon,$href])
            <a class="ins-card" href="{{ $href }}">
                <span><i class="fas fa-{{ $icon }}" aria-hidden="true"></i>{{ $label }}</span>
                <strong>{{ is_numeric($value) ? number_format($value) : $value }}</strong>
                <small>{{ $note }}</small>
            </a>
        @endforeach
    </section>
    <section class="ins-card">
        <header><h2>Requires Attention</h2><a href="{{ route('student.create') }}">Add student</a></header>
        <div class="ins-alerts">
            @forelse($attention as [$label,$n,$href])
                <a href="{{ $href }}"><strong>{{ number_format($n) }}</strong>{{ $label }}</a>
            @empty
                <span class="ins-ok">No open items in the selected scope.</span>
            @endforelse
        </div>
    </section>
    @foreach(['analytics'=>'Enrollment and performance','operations'=>'Personnel, schedules and demographics'] as $key=>$label)
        <section aria-label="{{ $label }}" data-panel="{{ route('admin.insights.panel',['panel'=>$key]+$scope) }}">
            <div class="ins-card ins-skeleton" role="status">Loading {{ strtolower($label) }}…</div>
            <noscript><a href="{{ route('admin.reports',$scope+['apply'=>1]) }}">Browse detailed reports</a></noscript>
        </section>
    @endforeach
</x-insights.shell>
