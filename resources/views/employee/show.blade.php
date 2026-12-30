<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Employee') }}
        </h2>
    </x-slot>

    <div class="py-12 px-4">
        <div class="max-w-2xl mx-auto bg-white dark:bg-gray-800 p-6 md:p-8 rounded-lg shadow">
            <div class="flex items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Edit Employee</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Update employee details.</p>
                </div>

                <a href="{{ route('employee.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 underline">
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

            <form method="POST" action="{{ route('employee.update', $employee) }}" enctype="multipart/form-data" class="space-y-4" novalidate>
                @csrf
                @method('PATCH')

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $employee->name) }}"
                        class="mt-1 block w-full rounded dark:bg-gray-900 dark:text-gray-100 px-3 py-2 text-sm border @error('name') border-red-500 focus:ring-red-300 @else border-gray-300 dark:border-gray-600 focus:ring-blue-300 @enderror focus:outline-none focus:ring"
                    >
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $employee->email) }}"
                        class="mt-1 block w-full rounded dark:bg-gray-900 dark:text-gray-100 px-3 py-2 text-sm border @error('email') border-red-500 focus:ring-red-300 @else border-gray-300 dark:border-gray-600 focus:ring-blue-300 @enderror focus:outline-none focus:ring"
                    >
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Phone</label>
                    <input
                        id="phone"
                        type="tel"
                        name="phone"
                        value="{{ old('phone', $employee->phone) }}"
                        class="mt-1 block w-full rounded dark:bg-gray-900 dark:text-gray-100 px-3 py-2 text-sm border @error('phone') border-red-500 focus:ring-red-300 @else border-gray-300 dark:border-gray-600 focus:ring-blue-300 @enderror focus:outline-none focus:ring"
                    >
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date of Birth & Gender -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="dob" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Date of Birth</label>
                        <input
                            id="dob"
                            type="date"
                            name="dob"
                            value="{{ old('dob', optional($employee->dob)->format('Y-m-d') ?? \Illuminate\Support\Carbon::parse($employee->dob)->format('Y-m-d')) }}"
                            class="mt-1 block w-full rounded dark:bg-gray-900 dark:text-gray-100 px-3 py-2 text-sm border @error('dob') border-red-500 focus:ring-red-300 @else border-gray-300 dark:border-gray-600 focus:ring-blue-300 @enderror focus:outline-none focus:ring"
                        >
                        @error('dob')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="gender" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Gender</label>
                        @php $selectedGender = old('gender', $employee->gender); @endphp
                        <select
                            id="gender"
                            name="gender"
                            class="mt-1 block w-full rounded dark:bg-gray-900 dark:text-gray-100 px-3 py-2 text-sm border @error('gender') border-red-500 focus:ring-red-300 @else border-gray-300 dark:border-gray-600 focus:ring-blue-300 @enderror focus:outline-none focus:ring"
                        >
                            <option value="">Select gender</option>
                            <option value="male" @selected($selectedGender === 'male')>Male</option>
                            <option value="female" @selected($selectedGender === 'female')>Female</option>
                            <option value="other" @selected($selectedGender === 'other')>Other</option>
                        </select>
                        @error('gender')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Department -->
                <div>
                    <label for="department_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Department</label>
                    @php $selectedDepartment = (string) old('department_id', $employee->department_id); @endphp
                    <select
                        id="department_id"
                        name="department_id"
                        class="mt-1 block w-full rounded dark:bg-gray-900 dark:text-gray-100 px-3 py-2 text-sm border @error('department_id') border-red-500 focus:ring-red-300 @else border-gray-300 dark:border-gray-600 focus:ring-blue-300 @enderror focus:outline-none focus:ring"
                    >
                        <option value="">Select department</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" @selected($selectedDepartment === (string) $department->id)>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Address -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Address</label>
                    <textarea
                        id="address"
                        name="address"
                        rows="3"
                        class="mt-1 block w-full rounded dark:bg-gray-900 dark:text-gray-100 px-3 py-2 text-sm border @error('address') border-red-500 focus:ring-red-300 @else border-gray-300 dark:border-gray-600 focus:ring-blue-300 @enderror focus:outline-none focus:ring"
                    >{{ old('address', $employee->address) }}</textarea>
                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Profile Picture -->
                <div>
                    <label for="profile_picture" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Profile Picture <span class="text-gray-400 font-normal">(Leave blank to keep current)</span>
                    </label>

                    @if ($employee->profile_picture)
                        <div class="mt-2 mb-3 flex items-center gap-3">
                            <img
                                src="{{ asset('storage/' . $employee->profile_picture) }}"
                                alt="{{ $employee->name }}"
                                class="h-16 w-16 rounded-full object-cover border border-gray-200 dark:border-gray-700"
                            >
                            <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                                <input type="checkbox" name="remove_picture" value="1" class="rounded border-gray-300 dark:border-gray-600">
                                Remove current photo
                            </label>
                        </div>
                    @endif

                    <input
                        id="profile_picture"
                        type="file"
                        name="profile_picture"
                        accept="image/jpeg,image/png,image/webp"
                        class="mt-1 block w-full text-sm text-gray-600 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                    >
                    @error('profile_picture')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('employee.index') }}" class="px-4 py-2 rounded border border-gray-300 dark:border-gray-600 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        Cancel
                    </a>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded text-sm font-medium hover:bg-blue-700 transition">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
