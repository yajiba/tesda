@props(['name','choices','selected'])
<label><span id="filter-{{ $name }}">{{ App\Services\Reporting\ReportScope::title($name) }}</span>
    @if(is_null($choices))
        <input type="date" name="{{ $name }}" value="{{ $selected }}">
    @else
        <select name="{{ $name }}">
            <option value="">All</option>
            @foreach($choices as $value=>$label)
                <option value="{{ $value }}" @selected((string)$value === (string)$selected)>{{ $label }}</option>
            @endforeach
        </select>
    @endif
</label>
