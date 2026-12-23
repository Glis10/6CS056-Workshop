<x-layouts.app title="Create Course">
    <div class="mx-auto w-full max-w-2xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Create Course</h1>

        <form action="{{ route('courses.store') }}" method="POST" class="mt-6 space-y-5">
            @csrf

            @include('course._form')

            <div class="flex flex-col gap-3 border-t border-slate-200 pt-5 sm:flex-row">
                <button type="submit"
                    class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-blue-800">Create Course</button>
                <a href="{{ route('courses.index') }}"
                    class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-xs hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
