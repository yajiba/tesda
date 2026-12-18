@props(['name', 'field', 'value' => null, 'options' => [], 'saved' => null])
@php
    [$label, $type] = $field;
    $required = !($field[2] ?? false);
    $id = 'reg-'.$name;
@endphp
<div class="reg-field" data-field="{{ $name }}" data-label="{{ $label }}"
    @isset($field[3]) data-condition="{{ $field[3] }}" @endisset>
    @if($type === 'checklist')
        @php($selected = (array) json_decode($value ?: '[]', true))
        <fieldset aria-describedby="{{ $id }}-error">
            <legend>{{ $label }} <span class="reg-count" aria-live="polite"></span></legend>
            <p>Select at least one. {{ $name === 'submitted_documents' ? 'Mark only received documents. Record outstanding requirements separately.' : 'Choose all that apply.' }}</p>
            <div class="reg-checks">
                @foreach($options as $key => $option)
                    <label><input type="checkbox" name="{{ $name }}[]" value="{{ $key }}" @checked(in_array($key, $selected))>
                        <span>{{ $option }}</span></label>
                @endforeach
            </div>
        </fieldset>
    @else
        <label for="{{ $id }}">{{ $label }} @if($required)<span class="reg-required" aria-hidden="true">*</span>@endif</label>
        @if(in_array($type, ['location', 'select', 'subjects']))
            <select id="{{ $id }}" name="{{ $name }}{{ $type === 'subjects' ? '[]' : '' }}"
                aria-describedby="{{ $id }}-error" @required($required) @if($type === 'subjects') multiple @endif
                @if($type === 'location') data-location data-saved="{{ $saved }}" @endif>
                @if($type !== 'subjects') <option value="">Select {{ strtolower($label) }}</option> @endif
                @if($value && !in_array($value, $options))
                    <option value="{{ $value }}" selected>{{ $value }}</option>
                @endif
                @foreach($options as $option)
                    <option @selected($value === $option)>{{ $option }}</option>
                @endforeach
            </select>
        @elseif($type === 'textarea')
            <textarea id="{{ $id }}" name="{{ $name }}" rows="3" maxlength="16000" aria-describedby="{{ $id }}-error">{{ $value }}</textarea>
        @else
            <div class="reg-control">
                @if($name === 'mobile')<span>+63</span>@endif
                <input id="{{ $id }}" type="{{ $type === 'year' ? 'number' : $type }}" name="{{ $name }}"
                    value="{{ $value }}" @required($required) aria-describedby="{{ $id }}-error"
                    @if($type === 'year') min="1900" max="{{ date('Y') }}" inputmode="numeric"
                    @elseif($type === 'date') max="{{ date('Y-m-d') }}"
                    @elseif($name === 'mobile') pattern="9[0-9]{9}" maxlength="10" placeholder="9XXXXXXXXX" inputmode="numeric"
                    @else maxlength="255" @endif>
            </div>
        @endif
    @endif
    <div class="reg-error" id="{{ $id }}-error"></div>
</div>
