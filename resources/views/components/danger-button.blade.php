<button {{ $attributes->merge(['type' => 'submit', 'class' => 'kt-btn kt-btn-danger']) }}>
  {{ $slot }}
</button>
