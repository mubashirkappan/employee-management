<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Employee</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10 px-4">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-6">Create Employee</h1>

        <!-- @if ($errors->any())
            <div class="mb-6 p-4 rounded bg-red-100 text-red-700 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif -->

<form method="POST" action="{{ route('employee.store') }}" enctype="multipart/form-data" class="space-y-4" novalidate>
    @csrf

    @if ($errors->any())
        <div class="p-4 rounded bg-red-50 border border-red-200 text-red-700 text-sm" role="alert">
            <p class="font-semibold mb-1">Please fix the following errors:</p>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Name -->
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name') }}"
            class="mt-1 block w-full rounded px-3 py-2 border @error('name') border-red-500 focus:ring-red-300 @else border-gray-300 focus:ring-blue-300 @enderror focus:outline-none focus:ring"
        >
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Email -->
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
        <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email') }}"
            class="mt-1 block w-full rounded px-3 py-2 border @error('email') border-red-500 focus:ring-red-300 @else border-gray-300 focus:ring-blue-300 @enderror focus:outline-none focus:ring"
        >
        @error('email')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Phone -->
    <div>
        <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
        <input
            id="phone"
            type="tel"
            name="phone"
            value="{{ old('phone') }}"
            class="mt-1 block w-full rounded px-3 py-2 border @error('phone') border-red-500 focus:ring-red-300 @else border-gray-300 focus:ring-blue-300 @enderror focus:outline-none focus:ring"
        >
        @error('phone')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Date of Birth & Gender -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="dob" class="block text-sm font-medium text-gray-700">Date of Birth</label>
            <input
                id="dob"
                type="date"
                name="dob"
                value="{{ old('dob') }}"
                class="mt-1 block w-full rounded px-3 py-2 border @error('dob') border-red-500 focus:ring-red-300 @else border-gray-300 focus:ring-blue-300 @enderror focus:outline-none focus:ring"
            >
            @error('dob')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
            <select
                id="gender"
                name="gender"
                class="mt-1 block w-full rounded px-3 py-2 bg-white border @error('gender') border-red-500 focus:ring-red-300 @else border-gray-300 focus:ring-blue-300 @enderror focus:outline-none focus:ring"
            >
                <option value="">Select gender</option>
                <option value="male" @selected(old('gender') === 'male')>Male</option>
                <option value="female" @selected(old('gender') === 'female')>Female</option>
                <option value="other" @selected(old('gender') === 'other')>Other</option>
            </select>
            @error('gender')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Department -->
    <div>
        <label for="department_id" class="block text-sm font-medium text-gray-700">Department</label>
        <select
            id="department_id"
            name="department_id"
            class="mt-1 block w-full rounded px-3 py-2 bg-white border @error('department_id') border-red-500 focus:ring-red-300 @else border-gray-300 focus:ring-blue-300 @enderror focus:outline-none focus:ring"
        >
            <option value="">Select department</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" @selected((string) old('department_id') === (string) $department->id)>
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
        <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
        <textarea
            id="address"
            name="address"
            rows="3"
            class="mt-1 block w-full rounded px-3 py-2 border @error('address') border-red-500 focus:ring-red-300 @else border-gray-300 focus:ring-blue-300 @enderror focus:outline-none focus:ring"
        >{{ old('address') }}</textarea>
        @error('address')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Profile Picture -->
    <div>
        <label for="profile_picture" class="block text-sm font-medium text-gray-700">
            Profile Picture <span class="text-gray-400 font-normal">(Optional)</span>
        </label>
        <input
            id="profile_picture"
            type="file"
            name="profile_picture"
            accept="image/jpeg,image/png,image/webp"
            class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
        >
        @error('profile_picture')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex justify-end pt-2">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
            Save
        </button>
    </div>
</form>
    </div>
</body>
</html>
