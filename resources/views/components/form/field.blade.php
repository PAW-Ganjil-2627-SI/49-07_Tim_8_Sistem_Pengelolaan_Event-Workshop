{{-- Label, teks bantuan, dan pesan error untuk satu input. --}}
@props(['name', 'label', 'required' => false, 'help' => null])

<div class="form-group">
  <label for="{{ $name }}" class="form-label">
    {{ $label }}
    @if ($required)
      <span class="required">*</span>
    @else
      <span class="optional">(opsional)</span>
    @endif
  </label>

  {{ $slot }}

  @if ($help)
    <div class="form-help">{{ $help }}</div>
  @endif
  @error($name)
    <div class="form-error">{{ $message }}</div>
  @enderror
</div>
