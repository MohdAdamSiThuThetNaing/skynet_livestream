<div class="form-group">
    {{ Form::label(str_slug($name) . "-input", $label, ["class" => "col-form-label"]) }}
    {{ Form::textarea($name, $value, array_merge(["class" => "form-control", "placeholder" => $label, "id" => str_slug($name) . "-input"], $attributes)) }}
    @if ($errors->has($name))
        <div class="form-text text-danger">{{ $errors->first($name) }}</div>
    @endif
</div>
