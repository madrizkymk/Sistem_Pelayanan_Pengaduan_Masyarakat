@props(['type' => 'success', 'message'])

@php
  $classes = match ($type) {
      'success' => 'bg-[rgba(212,160,23,0.08)] border-[rgba(212,160,23,0.12)] text-[var(--kt-secondary)]',
      'error' => 'bg-[rgba(220,38,38,0.06)] border-[rgba(220,38,38,0.12)] text-[var(--kt-accent)]',
      default => 'bg-white border-gray-100 text-[var(--kt-text)]',
  };
@endphp

<div {{ $attributes->merge(['class' => "card-compact {$classes}"]) }}>
  {{ $message }}
</div>
