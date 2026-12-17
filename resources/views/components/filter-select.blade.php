{{-- Dropdown filter pada halaman daftar. $options berbentuk [value => label]. --}}
@props(['name', 'label', 'options'])

<div class="form-group">
  <label for="filter_{{ $name }}" class="form-label">{{ $label }}</label>
  <select id="filter_{{ $name }}" name="{{ $name }}" class="form-control">
    <option value="">Semua</option>
    @foreach ($options as $value => $text)
      <option value="{{ $value }}" @selected((string) request($name) === (string) $value)>{{ $text }}</option>
    @endforeach
  </select>
</div>
