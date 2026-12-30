<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('New Department') }}
        </h2>
    </x-slot>

    <div class="py-12 px-4">
        <div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 md:p-8 rounded-lg shadow">
            <div class="flex items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">New Department</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Add a department for assigning employees.</p>
                </div>

                <a
                    href="{{ route('department.index') }}"
                    class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 underline"
                >
                    Back to list
                </a>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 rounded bg-red-50 border border-red-200 text-red-700 text-sm" role="alert">
                    <p class="font-semibold mb-1">Please fix the following errors:</p>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('department.store') }}" class="space-y-4" novalidate>
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Department Name</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        placeholder="e.g. Human Resources"
                        class="mt-1 block w-full rounded dark:bg-gray-900 dark:text-gray-100 px-3 py-2 text-sm border @error('name') border-red-500 focus:ring-red-300 @else border-gray-300 dark:border-gray-600 focus:ring-blue-300 @enderror focus:outline-none focus:ring"
                    >
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a
                        href="{{ route('department.index') }}"
                        class="px-4 py-2 rounded border border-gray-300 dark:border-gray-600 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition"
                    >
                        Cancel
                    </a>
                    <button
                        type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded text-sm font-medium hover:bg-blue-700 transition"
                    >
                        Save Department
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
