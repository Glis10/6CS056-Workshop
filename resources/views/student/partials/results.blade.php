@forelse($students as $student)
    <tr class="hover:bg-slate-50">
        <td class="px-4 py-4 text-slate-500 tabular-nums">{{ $student->id }}</td>
        <td class="min-w-36 px-4 py-4 font-semibold text-slate-900 wrap-anywhere">{{ $student->name }}</td>
        <td class="px-4 py-4 whitespace-nowrap">{{ $student->email }}</td>
        <td class="px-4 py-4 whitespace-nowrap tabular-nums">{{ $student->phone }}</td>
        <td class="px-4 py-4 whitespace-nowrap">{{ $student->date_of_birth?->format('d M Y') }}</td>
        <td class="px-2 py-2 whitespace-nowrap">
            <div class="flex items-center gap-1">
                <a href="{{ route('students.show', $student) }}" class="rounded-md px-2 py-2.5 font-semibold text-blue-700 hover:bg-blue-50 hover:text-blue-800">View</a>
                <a href="{{ route('students.edit', $student) }}" class="rounded-md px-2 py-2.5 font-semibold text-blue-700 hover:bg-blue-50 hover:text-blue-800">Edit</a>
                <x-delete-form :action="route('students.destroy', $student)" />
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="px-4 py-8 text-slate-500">No students found.</td>
    </tr>
@endforelse
