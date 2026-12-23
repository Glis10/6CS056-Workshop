<x-layouts.app title="Course Details">
    <div class="mx-auto w-full max-w-3xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Course Details</h1>

        <dl class="my-6 grid grid-cols-1 gap-5 border-t border-slate-200 pt-6 wrap-anywhere md:grid-cols-2 md:gap-x-8">
            <div>
                <dt class="text-sm font-medium text-slate-500">Name</dt>
                <dd class="mt-1 text-lg font-semibold">{{ $course->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">ID</dt>
                <dd class="mt-1 font-medium">{{ $course->id }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-slate-500">Description</dt>
                <dd class="mt-1 text-slate-700">{{ $course->description }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Duration</dt>
                <dd class="mt-1 font-medium">{{ $course->duration }} weeks</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Fee</dt>
                <dd class="mt-1 font-medium">{{ $course->fee }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Difficulty</dt>
                <dd class="mt-1 font-medium">{{ $course->difficulty }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Is Active</dt>
                <dd class="mt-1 font-medium">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
            </div>
        </dl>

        <div class="flex flex-col gap-3 border-t border-slate-200 pt-5 sm:flex-row">
            <a href="{{ route('courses.edit', $course) }}"
                class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-blue-800">Edit Course</a>
            <a href="{{ route('courses.index') }}"
                class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-xs hover:bg-slate-50">Back to Courses</a>
        </div>
    </div>
</x-layouts.app>
