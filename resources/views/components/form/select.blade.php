{{-- Slot berisi <option>. --}}
@props(['name', 'label', 'required' => false, 'help' => null])

<x-form.field :name="$name" :label="$label" :required="$required" :help="$help">
  <select
    id="{{ $name }}"
    name="{{ $name }}"
    @required($required)
    {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}
  >
    {{ $slot }}
  </select>
</x-form.field>
