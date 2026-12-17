@props(['name', 'label', 'value' => null, 'required' => false, 'help' => null])

<x-form.field :name="$name" :label="$label" :required="$required" :help="$help">
  <textarea
    id="{{ $name }}"
    name="{{ $name }}"
    @required($required)
    {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}
  >{{ old($name, $value) }}</textarea>
</x-form.field>
