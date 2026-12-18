<article class="ins-card">
    <header>
        <h2>Registration and enrollment trends</h2>
        <small>{{ $trend['from'] }} – {{ $trend['to'] }}</small>
    </header>
    <p>Monthly counts · diploma subject and training transactions combined · unique learners counted once per month</p>
    <div class="ins-actions">
        @foreach(['students'=>'Registrations','enrollments'=>'Subject enrollments','training'=>'Training enrollments'] as $key=>$name)
            <a href="{{ App\Services\Reporting\ReportScope::link($key,$scope,['from_date'=>$trend['from'],'to_date'=>$trend['to']]) }}">{{ $name }}</a>
        @endforeach
    </div>
    @if($trend['max'])
        <div class="ins-legend"><span>Registered</span><span>Transactions</span><span>Unique enrolled</span></div>
        <div class="ins-trend" role="region" aria-label="Monthly totals in legend order" tabindex="0">
            @foreach($trend['months'] as $period=>$values)
                <div>
                    <div class="ins-bars" aria-hidden="true">
                        @foreach($values as $index=>$value)
                            <i style="height:{{ 100*$value/$trend['max'] }}%" title="{{ $period }} · {{ ['Registrations','Transactions','Unique enrolled'][$index] }} · {{ $value }}"></i>
                        @endforeach
                    </div>
                    <b>{{ $period }}</b>
                    <small>{{ implode(' / ',$values) }}</small>
                </div>
            @endforeach
        </div>
    @else
        <p>No registrations or enrollments for this interval.</p>
    @endif
</article>
<div class="ins-grid">
    @foreach($charts as $chart)<x-insights.chart :chart="$chart" />@endforeach
</div>
