@props(['name', 'label', 'value' => ''])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}"
        {{ $attributes->class('block min-h-24 w-full resize-y rounded-lg border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 shadow-xs outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100') }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
