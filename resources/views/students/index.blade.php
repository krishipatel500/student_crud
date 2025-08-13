<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">
            Student List
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Success Message -->
            @if(session('success'))
            <div
                class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded dark:bg-green-800 dark:text-white">
                {{ session('success') }}
            </div>
            @endif

            <!-- Search & Add Button -->
            <div class="flex justify-between items-center">
                <form method="GET" action="{{ route('students.index') }}" class="flex gap-2">
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                        class="rounded border-gray-300 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-white"
                        placeholder="Search by name or city">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                        Search
                    </button>
                </form>

                <a href="{{ route('students.create') }}"
                    class="bg-green-600 hover:bg-green-700 text-white font-bold px-4 py-2 rounded shadow">
                    + Add Student
                </a>
            </div>

            <!-- Student Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full mt-6 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <thead>
                        <tr
                            class="bg-gray-100 dark:bg-gray-700 text-left text-sm uppercase text-gray-800 dark:text-white">
                            <th class="px-6 py-3">Name</th>
                            <th class="px-6 py-3">Email</th>
                            <th class="px-6 py-3">Phone</th>
                            <th class="px-6 py-3">City</th>
                            <th class="px-6 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                        <tr class="border-t dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 text-gray-800 dark:text-white">{{ $student->name }}</td>
                            <td class="px-6 py-4 text-gray-800 dark:text-white">{{ $student->email }}</td>
                            <td class="px-6 py-4 text-gray-800 dark:text-white">{{ $student->phone }}</td>
                            <td class="px-6 py-4 text-gray-800 dark:text-white">{{ $student->city }}</td>
                            <td class="px-6 py-4 flex space-x-2">
                                <a href="{{ route('students.edit', $student->id) }}"
                                    class="text-indigo-600 dark:text-indigo-400 hover:underline">Edit</a>
                                <form action="{{ route('students.destroy', $student->id) }}" method="POST"
                                    onsubmit="return confirm('Delete this student?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 dark:text-red-400 hover:underline">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-800 dark:text-white">
                                No students found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
              </div>

            <!-- Pagination -->
            <div class="mt-4 text-gray-800 dark:text-white">
                {{ $students->links() }}
            </div>

        </div>
    </div>
</x-app-layout>