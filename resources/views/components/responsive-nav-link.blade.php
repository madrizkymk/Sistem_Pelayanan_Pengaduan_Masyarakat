@props(['active'])

@php
  $classes =
      $active ?? false
          ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[var(--kt-primary)] text-start text-base font-medium text-[var(--kt-primary)] bg-[rgba(30,58,138,0.04)] focus:outline-none transition duration-150 ease-in-out'
          : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-[var(--kt-muted)] hover:text-[var(--kt-primary)] hover:bg-[rgba(30,58,138,0.02)] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
  {{ $slot }}
</a>
