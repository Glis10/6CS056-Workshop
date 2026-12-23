<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Courses</h1>
            <p class="mt-1 text-sm text-slate-600 sm:text-base">Browse course descriptions, fees and availability.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="shrink-0 inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-blue-800">Create Course</a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="p-4 sm:p-6">
            <label for="course-search" class="mb-1.5 block text-sm font-semibold text-slate-700">Search courses</label>
            <div class="flex flex-col gap-3 sm:flex-row">
                <input type="search" id="course-search" name="search" placeholder="Search by course name"
                    class="min-w-0 block min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 shadow-xs outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                <button type="button" id="search-button" class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-blue-800">Search</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-left text-sm text-slate-700">
                <thead class="border-y border-slate-200 bg-slate-100 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Description</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Duration</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Fee</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Difficulty</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Active</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-slate-200">
                    @include('course.partials.results', ['courses' => $courses])
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
