<div class="form-group">
    <div class="custom-control custom-checkbox">
        {{ Form::checkbox($name, $value, $checked, array_merge(["class" => "custom-control-input", "id" => str_slug($name) . "-checkbox"], $attributes)) }}
        {{ Form::label(str_slug($name) . "-checkbox", $label, ["class" => "custom-control-label"]) }}
    </div>
    @if ($errors->has($name))
        <div class="form-text text-danger">{{ $errors->first($name) }}</div>
    @endif
</div>
