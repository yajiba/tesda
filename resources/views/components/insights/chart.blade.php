@props(['chart'])
<article class="ins-card">
    <header><h2>{{ $chart['title'] }}</h2><a href="{{ $chart['link'] }}">Full report</a></header>
    @if($chart['denominator'])
        <p>{{ $chart['summary'] }} · Share of {{ $chart['measure'] }}</p>
        @foreach($chart['rows'] as $row)
            @php($n = $row->{$chart['measure']})
            <div class="ins-bar">
                <span>{{ $row->category }}</span>
                <strong>{{ number_format($n) }} · {{ App\Services\Reporting\ReportTable::rate($n,$chart['denominator']) }}</strong>
                <progress value="{{ $n }}" max="{{ $chart['denominator'] }}" aria-label="{{ $row->category }}"></progress>
            </div>
        @endforeach
    @else
        <p>No matching records for this scope.</p>
    @endif
</article>
