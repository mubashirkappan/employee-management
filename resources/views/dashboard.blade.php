<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- {{ __("You're logged in!") }} -->
                    <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800 border border-gray-300 dark:border-gray-700 px-4 py-2"
                        href="{{ route('employee.create') }}">
                        New Employee
                    </a>
                    <!-- Search -->
                    <form method="GET" action="{{ route('employee.index') }}" class="mb-5 flex gap-2">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search Employee name..."
                            class="w-full sm:w-72 rounded dark:bg-gray-900 dark:text-gray-100 border border-gray-300 dark:border-gray-600 px-3 py-2 text-sm focus:outline-none focus:ring focus:ring-blue-300">
                        <select name="per_page" onchange="this.form.submit()" aria-label="Employees per page" class="rounded dark:bg-gray-900 dark:text-gray-100 border border-gray-300 dark:border-gray-600 ps-3 pe-8 py-2 text-sm">
                            @foreach ([5, 10, 25, 50] as $size)
                            <option value="{{ $size }}" @selected($employees->perPage() === $size)>
                                {{ $size }}
                            </option>
                            @endforeach
                        </select>
                        <button
                            type="submit"
                            class="px-4 py-2 rounded bg-gray-800 text-white text-sm hover:bg-gray-900 transition">
                            Search
                        </button>
                        @if (request('search'))
                        <a
                            href="{{ route('employee.index') }}"
                            class="px-4 py-2 rounded border border-gray-300 dark:border-gray-600 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                            Reset
                        </a>
                        @endif
                    </form>
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200 dark:border-gray-700 divide-y divide-gray-200 dark:divide-gray-700 text-sm text-left">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                                    <th class="px-4 py-3 font-semibold whitespace-nowrap">Phone</th>
                                    <th class="px-4 py-3 font-semibold whitespace-nowrap">DOB</th>
                                    <th class="px-4 py-3 font-semibold whitespace-nowrap">Age</th>
                                    <th class="px-4 py-3 font-semibold whitespace-nowrap">Department</th>
                                    <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($employees as $employee)
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $employee->name }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $employee->phone }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        {{ $employee->dob ? \Illuminate\Support\Carbon::parse($employee->dob)->format('d M Y') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        {{ $employee->dob ? \Illuminate\Support\Carbon::parse($employee->dob)->age : '-' }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $employee->department->name ?? '-' }}</td>

                                    <td class="px-4 py-3 whitespace-nowrap text-right">
                                        <div class="inline-flex items-center gap-2">
                                            {{-- Edit --}}
                                            <a
                                                href="{{ route('employee.edit', $employee) }}"
                                                title="Edit"
                                                aria-label="Edit {{ $employee->name }}"
                                                class="p-1.5 rounded text-blue-600 hover:bg-blue-50 hover:text-blue-800 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 7.125L16.862 4.487" />
                                                </svg>
                                            </a>

                                            {{-- Delete --}}
                                            <form
                                                method="POST"
                                                action="{{ route('employee.destroy', $employee) }}"
                                                onsubmit="return confirm('Delete {{ addslashes($employee->name) }}?');"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    title="Delete"
                                                    aria-label="Delete {{ $employee->name }}"
                                                    class="p-1.5 rounded text-red-600 hover:bg-red-50 hover:text-red-800 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($employees instanceof \Illuminate\Pagination\AbstractPaginator && $employees->total() > 0)
                    <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm">
                        <div class="text-gray-600 dark:text-gray-400">
                            Page {{ $employees->currentPage() }} of {{ $employees->lastPage() }}
                        </div>

                        <div class="flex items-center gap-2">
                            @if ($employees->onFirstPage())
                            <span class="px-3 py-1.5 rounded border border-gray-200 dark:border-gray-700 text-gray-400 cursor-not-allowed">
                                First
                            </span>
                            <span class="px-3 py-1.5 rounded border border-gray-200 dark:border-gray-700 text-gray-400 cursor-not-allowed">
                                Previous
                            </span>
                            @else
                            <a href="{{ $employees->url(1) }}" class="px-3 py-1.5 rounded border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700">
                                First
                            </a>
                            <a href="{{ $employees->previousPageUrl() }}" class="px-3 py-1.5 rounded border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700">
                                Previous
                            </a>
                            @endif

                            @if ($employees->hasMorePages())
                            <a href="{{ $employees->nextPageUrl() }}" class="px-3 py-1.5 rounded border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700">
                                Next
                            </a>
                            <a href="{{ $employees->url($employees->lastPage()) }}" class="px-3 py-1.5 rounded border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700">
                                Last
                            </a>
                            @else
                            <span class="px-3 py-1.5 rounded border border-gray-200 dark:border-gray-700 text-gray-400 cursor-not-allowed">
                                Next
                            </span>
                            <span class="px-3 py-1.5 rounded border border-gray-200 dark:border-gray-700 text-gray-400 cursor-not-allowed">
                                Last
                            </span>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
