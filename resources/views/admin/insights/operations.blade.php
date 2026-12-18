<div class="ins-grid">
    <article class="ins-card">
        <header><h2>Personnel overview</h2><a href="{{ App\Services\Reporting\ReportScope::link('teaching',$scope) }}">Teaching assignments</a></header>
        @foreach($staff as $key=>$counts)
            <div class="ins-line">
                <a href="{{ App\Services\Reporting\ReportScope::link($key,$scope) }}">{{ ucfirst($key) }} · {{ $counts->total }}</a>
                <span>{{ $counts->active }} active · {{ $counts->inactive }} inactive</span>
            </div>
            <p>{{ $counts->assigned }} active with assignments · {{ $counts->active - $counts->assigned }} without · {{ $counts->workload }} {{ $key==='trainers'?'ongoing batches':'assessment assignments' }}</p>
        @endforeach
    </article>
    <article class="ins-card">
        <header><h2>Upcoming schedules</h2><a href="{{ App\Services\Reporting\ReportScope::link('batches',$scope) }}">All batches</a></header>
        @forelse($events as $event)
            <a class="ins-line" href="{{ $event['link'] }}"><span>{{ $event['label'] }}</span><time>{{ $event['date'] }}</time></a>
        @empty
            <p>No upcoming events in this scope.</p>
        @endforelse
    </article>
</div>
<section class="ins-card">
    <header><h2>Student demographics</h2><small>By registration date · Age on {{ $reference }}</small></header>
    <div class="ins-grid">
        @foreach($demographics as $chart)<x-insights.chart :chart="$chart" />@endforeach
    </div>
</section>
<article class="ins-card">
    <header><h2>Recent activities</h2><a href="{{ App\Services\Reporting\ReportScope::link('activity',$scope) }}">View activity log</a></header>
    @forelse($activity as $row)
        <div class="ins-line">
            <span><i class="far fa-clock" aria-hidden="true"></i> {{ $row->event }} @if($row->actor) · {{ $row->actor }} @endif</span>
            <time>{{ $row->recorded }}</time>
        </div>
    @empty
        <p>No recorded events in this interval.</p>
    @endforelse
</article>
