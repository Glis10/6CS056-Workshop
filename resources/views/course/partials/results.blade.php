@forelse ($courses as $course)
    <tr class="hover:bg-slate-50">
        <td class="px-4 py-4 text-slate-500 tabular-nums">{{ $course->id }}</td>
        <td class="min-w-36 px-4 py-4 font-semibold text-slate-900 wrap-anywhere">{{ $course->name }}</td>
        <td class="min-w-52 px-4 py-4 text-slate-600 wrap-anywhere">{{ $course->description }}</td>
        <td class="px-4 py-4 whitespace-nowrap">{{ $course->duration }} weeks</td>
        <td class="px-4 py-4 whitespace-nowrap tabular-nums">{{ $course->fee }}</td>
        <td class="px-4 py-4 text-xs font-semibold">{{ $course->difficulty }}</td>
        <td class="px-4 py-4">
            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-green-50 text-green-800' : 'bg-slate-100 text-slate-600' }}">
                {{ $course->is_active ? 'Yes' : 'No' }}
            </span>
        </td>
        <td class="px-2 py-2 whitespace-nowrap">
            <div class="flex items-center gap-1">
                <a href="{{ route('courses.show', $course) }}" class="rounded-md px-2 py-2.5 font-semibold text-blue-700 hover:bg-blue-50 hover:text-blue-800">View</a>
                <a href="{{ route('courses.edit', $course) }}" class="rounded-md px-2 py-2.5 font-semibold text-blue-700 hover:bg-blue-50 hover:text-blue-800">Edit</a>
                <x-delete-form :action="route('courses.destroy', $course)" />
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="8" class="px-4 py-8 text-slate-500">No Courses Found.</td>
    </tr>
@endforelse
