@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium kt-muted']) }}>
  {{ $value ?? $slot }}
</label>
