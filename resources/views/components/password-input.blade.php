@props([
    'id',
    'name',
    'placeholder' => '••••••••',
    'autocomplete' => 'current-password',
    'required' => true,
    'inputClass' => 'w-full bg-[#2a2a2a] border border-gray-700 rounded-lg pl-4 pr-12 py-3 text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition',
])

{{--
    Password field with a show/hide (eye) button.
    Props: id, name, autocomplete, placeholder, required, inputClass (to restyle on light pages).
--}}

<div class="relative">
    <input id="{{ $id }}" type="password" name="{{ $name }}"
           placeholder="{{ $placeholder }}" autocomplete="{{ $autocomplete }}"
           @if($required) required @endif
           {{ $attributes->merge(['class' => $inputClass]) }}>

    <button type="button" onclick="togglePasswordVisibility('{{ $id }}', this)"
            class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 hover:text-orange-500 focus:outline-none focus:text-orange-500 transition"
            aria-label="Show password" aria-pressed="false" title="Show password">
        <!-- eye (password hidden) -->
        <svg data-icon="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
        <!-- eye-off (password visible) -->
        <svg data-icon="hide" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
    </button>
</div>

@once
    <script>
        function togglePasswordVisibility(id, btn) {
            var input = document.getElementById(id);
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-pressed', show ? 'true' : 'false');
            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            btn.setAttribute('title', show ? 'Hide password' : 'Show password');
            btn.querySelector('[data-icon="show"]').classList.toggle('hidden', show);
            btn.querySelector('[data-icon="hide"]').classList.toggle('hidden', !show);
        }
    </script>
@endonce
