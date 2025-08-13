<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ isset($student) ? 'Edit' : 'Add' }} Student
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-lg sm:rounded-lg p-8">

                <!-- Error Display -->
                @if ($errors->any())
                <div class="mb-4">
                    <div class="text-red-600 font-semibold">Please fix the following:</div>
                    <ul class="mt-2 list-disc list-inside text-sm text-red-500">
                        @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ isset($student) ? route('students.update', $student) : route('students.store') }}"
                    method="POST" class="space-y-6">
                    @csrf
                    @if(isset($student))
                    @method('PUT')
                    @endif

                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
                        <input type="text" name="name" value="{{ old('name', $student->name ?? '') }}"
                            class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-white dark:border-gray-600"
                            required>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $student->email ?? '') }}"
                            class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-white dark:border-gray-600"
                            required>
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $student->phone ?? '') }}"
                            class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-white dark:border-gray-600"
                            required>
                    </div>

                    <!-- City -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">City</label>
                        <input type="text" name="city" value="{{ old('city', $student->city ?? '') }}"
                            class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-white dark:border-gray-600"
                            required>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-between items-center mt-8">
                        <a href="{{ route('students.index') }}"
                            class="text-sm text-blue-600 hover:underline dark:text-blue-400">
                            ← Back to Student List
                        </a>

                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-md shadow transition duration-150">
                            {{ isset($student) ? 'Update Student' : 'Add Student' }}
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>