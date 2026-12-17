@props(['cancel', 'submit'])

<div class="form-actions">
  <a href="{{ $cancel }}" class="btn btn-secondary">Batal</a>
  <button type="submit" class="btn btn-primary">{{ $submit }}</button>
</div>
