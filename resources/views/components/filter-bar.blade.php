@props(['action'])

<form method="GET" action="{{ $action }}" class="filter-bar">
  {{ $slot }}
  <button type="submit" class="btn btn-primary">Filter</button>
  @if (collect(request()->except('page'))->filter()->isNotEmpty())
    <a href="{{ $action }}" class="btn btn-secondary">Reset</a>
  @endif
</form>
