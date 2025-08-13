<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ isset($student) ? 'Edit' : 'Add' }} Student
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">

                <!-- Flash error messages -->
                @if ($errors->any())
                <div class="mb-4">
                    <div class="font-medium text-red-600">Whoops! Something went wrong.</div>
                    <ul class="mt-3 list-disc list-inside text-sm text-red-600">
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
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
                        <input type="text" name="name" value="{{ old('name', $student->name ?? '') }}"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:ring focus:ring-blue-200 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            required>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                        <input type="email" name="email" value="{{ old('email', $student->email ?? '') }}"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:ring focus:ring-blue-200 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            required>
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $student->phone ?? '') }}"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:ring focus:ring-blue-200 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            required>
                    </div>

                    <!-- City -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">City</label>
                        <input type="text" name="city" value="{{ old('city', $student->city ?? '') }}"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:ring focus:ring-blue-200 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            required>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-between items-center mt-6">
                        <a href="{{ route('students.index') }}" class="text-sm text-blue-500 hover:underline">
                            ← Back to List
                        </a>

                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-md shadow-md transition duration-150">
                            {{ isset($student) ? 'Update' : 'Submit' }}
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>