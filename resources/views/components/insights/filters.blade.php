@props(['keys','scope','options','report'=>null,'groups'=>[]])
@php
    $extra = array_diff($keys,['sy','semester','from_date','to_date']);
    $expanded = count(array_intersect(array_keys($scope),$extra)) > 0;
@endphp
<form class="ins-filters" method="get" action="{{ request()->url() }}">
    <input type="hidden" name="apply" value="1">
    <div class="ins-row">
        @foreach(array_diff($keys,$extra) as $key)
            <x-insights.control :name="$key" :choices="$options[$key] ?? null" :selected="$scope[$key] ?? ''" />
        @endforeach
        @if($report)
            <label>Search records
                <input type="search" name="q" maxlength="100" value="{{ request('q') }}" placeholder="Search visible fields">
            </label>
            <label>Group by
                <select name="group">
                    <option value="">Individual records</option>
                    @foreach($groups as $key)
                        <option value="{{ $key }}" @selected(request('group')===$key)>{{ App\Services\Reporting\ReportScope::title($key) }}</option>
                    @endforeach
                </select>
            </label>
            <label>Rows
                <select name="size">
                    @foreach([10,25,50,100] as $count)
                        <option @selected(request('size',25)==$count)>{{ $count }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        <button class="ins-button primary" type="submit">Apply filters</button>
        <a class="ins-button" href="{{ request()->url() }}">Reset filters</a>
    </div>
    @if($extra)
        <details @if($expanded) open @endif>
            <summary>More filters</summary>
            <div class="ins-row">
                @foreach($extra as $key)
                    <x-insights.control :name="$key" :choices="$options[$key]" :selected="$scope[$key] ?? ''" />
                @endforeach
            </div>
        </details>
    @endif
</form>
