@php
    $course = $course ?? new \App\Models\Course(['is_active' => true]);
@endphp

<x-form-input name="name" label="Name" :value="$course->name" />

<x-form-textarea name="description" label="Description" :value="$course->description" />

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <x-form-input name="duration" label="Duration (weeks)" type="number" min="1" :value="$course->duration" />
    <x-form-input name="fee" label="Fee" type="number" step="0.01" min="0" :value="$course->fee" />
</div>

<div>
    <label for="difficulty" class="mb-1.5 block text-sm font-semibold text-slate-700">Difficulty</label>
    <select id="difficulty" name="difficulty"
        class="block min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 shadow-xs outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
        @foreach(['EASY', 'MEDIUM','HARD'] as $level)
            <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)> {{ $level }} </option>
        @endforeach
    </select>
    @error('difficulty')
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="flex items-center gap-2">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $course->is_active))
        class="size-5 cursor-pointer accent-blue-700 focus:ring-2 focus:ring-blue-100">
    <label for="is_active" class="cursor-pointer text-sm font-semibold text-slate-700">Active</label>
</div>
