@props(['active'])

@php
  $classes =
      $active ?? false
          ? 'inline-flex items-center px-3 py-2 border-b-2 border-[var(--kt-primary)] text-sm font-medium leading-5 text-[var(--kt-primary)] focus:outline-none transition duration-150 ease-in-out'
          : 'inline-flex items-center px-3 py-2 border-b-2 border-transparent text-sm font-medium leading-5 text-[var(--kt-muted)] hover:text-[var(--kt-primary)] hover:border-[rgba(30,58,138,0.08)] focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
  {{ $slot }}
</a>
