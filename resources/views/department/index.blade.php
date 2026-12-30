<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Departments') }}
        </h2>
    </x-slot>

    <div class="py-12 px-4">
        <div class="max-w-5xl mx-auto bg-white dark:bg-gray-800 p-6 md:p-8 rounded-lg shadow">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Departments</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Manage departments and view assigned employees.</p>
                </div>

                <div class="flex items-center gap-3">
                    <!-- <a
                        href="{{ route('employee.index') }}"
                        class="px-4 py-2 rounded border border-gray-300 dark:border-gray-600 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition"
                    >
                        Back to Employees
                    </a> -->
                    <a
                        href="{{ route('department.create') }}"
                        class="inline-flex items-center justify-center bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition text-sm font-medium">
                        + Add Department
                    </a>
                </div>
            </div>

            @if (session('success'))
            <div class="mb-4 p-3 rounded bg-green-50 border border-green-200 text-green-700 text-sm" role="alert">
                {{ session('success') }}
            </div>
            @endif

            @if (session('error'))
            <div class="mb-4 p-3 rounded bg-red-50 border border-red-200 text-red-700 text-sm" role="alert">
                {{ session('error') }}
            </div>
            @endif

            <!-- Search -->
            <form method="GET" action="{{ route('department.index') }}" class="mb-5 flex gap-2">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search department name..."
                    class="w-full sm:w-72 rounded dark:bg-gray-900 dark:text-gray-100 border border-gray-300 dark:border-gray-600 px-3 py-2 text-sm focus:outline-none focus:ring focus:ring-blue-300">
                <button
                    type="submit"
                    class="px-4 py-2 rounded bg-gray-800 text-white text-sm hover:bg-gray-900 transition">
                    Search
                </button>
                <select name="per_page" onchange="this.form.submit()" aria-label="Employees per page" class="rounded dark:bg-gray-900 dark:text-gray-100 border border-gray-300 dark:border-gray-600 ps-3 pe-8 py-2 text-sm">
                    @foreach ([5, 10, 25, 50] as $size)
                    <option value="{{ $size }}" @selected($departments->perPage() === $size)>
                        {{ $size }}
                    </option>
                    @endforeach
                </select>
                @if (request('search'))
                <a
                    href="{{ route('department.index') }}"
                    class="px-4 py-2 rounded border border-gray-300 dark:border-gray-600 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Reset
                </a>
                @endif
            </form>

            <!-- Table -->
            <div class="overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Employees</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                        @forelse ($departments as $department)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-3 whitespace-nowrap text-gray-500 dark:text-gray-400">
                                {{ method_exists($departments, 'firstItem') ? $departments->firstItem() + $loop->index : $loop->iteration }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900 dark:text-gray-100">
                                {{ $department->name }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                                    {{ $department->employees_count ?? 0 }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">

                                    <form
                                        method="POST"
                                        action="{{ route('department.destroy', $department) }}"
                                        onsubmit="return confirm('Delete {{ addslashes($department->name) }}?');"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            title="Delete"
                                            aria-label="Delete {{ $department->name }}"
                                            class="p-1.5 rounded text-red-600 hover:bg-red-50 hover:text-red-800 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                No departments found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($departments instanceof \Illuminate\Pagination\AbstractPaginator && $departments->hasPages())
            <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm">
                <div class="text-gray-600 dark:text-gray-400">
                    Showing {{ $departments->firstItem() }} to {{ $departments->lastItem() }} of {{ $departments->total() }} (Page {{ $departments->currentPage() }} of {{ $departments->lastPage() }})
                </div>

                <div class="flex items-center gap-2">
                    @if ($departments->onFirstPage())
                    <span class="px-3 py-1.5 rounded border border-gray-200 dark:border-gray-700 text-gray-400 cursor-not-allowed">First</span>
                    <span class="px-3 py-1.5 rounded border border-gray-200 dark:border-gray-700 text-gray-400 cursor-not-allowed">Previous</span>
                    @else
                    <a href="{{ $departments->url(1) }}" class="px-3 py-1.5 rounded border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">First</a>
                    <a href="{{ $departments->previousPageUrl() }}" class="px-3 py-1.5 rounded border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Previous</a>
                    @endif

                    @if ($departments->hasMorePages())
                    <a href="{{ $departments->nextPageUrl() }}" class="px-3 py-1.5 rounded border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Next</a>
                    <a href="{{ $departments->url($departments->lastPage()) }}" class="px-3 py-1.5 rounded border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Last</a>
                    @else
                    <span class="px-3 py-1.5 rounded border border-gray-200 dark:border-gray-700 text-gray-400 cursor-not-allowed">Next</span>
                    <span class="px-3 py-1.5 rounded border border-gray-200 dark:border-gray-700 text-gray-400 cursor-not-allowed">Last</span>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
