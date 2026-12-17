@props(['name', 'label', 'value' => null, 'type' => 'text', 'required' => false, 'help' => null])

<x-form.field :name="$name" :label="$label" :required="$required" :help="$help">
  <input
    type="{{ $type }}"
    id="{{ $name }}"
    name="{{ $name }}"
    value="{{ $type === 'password' ? '' : old($name, $value) }}"
    @required($required)
    {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}
  >
</x-form.field>
