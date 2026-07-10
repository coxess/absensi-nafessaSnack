<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Employee Detail') }}</h2>
            <a href="{{ route('employees.edit', $employee) }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                {{ __('Edit') }}
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="text-sm text-gray-600">
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('employees.index') }}" class="text-blue-600 hover:underline">Employees</a>
                <span class="mx-2">/</span>
                <span>{{ $employee->employee_code }}</span>
            </div>

            @if (session('success'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
            @endif

            <div class="grid gap-4 md:grid-cols-2">
                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900">Employee Information</h3>
                    <dl class="space-y-3 text-sm">
                        <div><dt class="font-medium text-gray-500">Employee Code</dt><dd class="text-gray-900">{{ $employee->employee_code }}</dd></div>
                        <div><dt class="font-medium text-gray-500">Full Name</dt><dd class="text-gray-900">{{ $employee->full_name }}</dd></div>
                        <div><dt class="font-medium text-gray-500">Username</dt><dd class="text-gray-900">{{ $employee->user?->username }}</dd></div>
                        <div><dt class="font-medium text-gray-500">Position</dt><dd class="text-gray-900">{{ $employee->position }}</dd></div>
                        <div><dt class="font-medium text-gray-500">Phone</dt><dd class="text-gray-900">{{ $employee->phone ?: '-' }}</dd></div>
                        <div><dt class="font-medium text-gray-500">Address</dt><dd class="text-gray-900">{{ $employee->address ?: '-' }}</dd></div>
                        <div><dt class="font-medium text-gray-500">Status</dt><dd class="text-gray-900">{{ ucfirst($employee->status) }}</dd></div>
                        <div><dt class="font-medium text-gray-500">Created At</dt><dd class="text-gray-900">{{ $employee->created_at?->format('d M Y') }}</dd></div>
                        <div><dt class="font-medium text-gray-500">Updated At</dt><dd class="text-gray-900">{{ $employee->updated_at?->format('d M Y') }}</dd></div>
                    </dl>
                </div>

                <div class="space-y-4">
                    <div class="bg-white p-6 shadow sm:rounded-lg">
                        <p class="text-sm font-medium text-gray-500">Total Attendance</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $employee->attendance_records_count }}</p>
                    </div>

                    <div class="bg-white p-6 shadow sm:rounded-lg">
                        <p class="text-sm font-medium text-gray-500">Total Leave Request</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $employee->leave_requests_count }}</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('employees.index') }}" class="inline-flex rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                {{ __('Back') }}
            </a>
        </div>
    </div>
</x-app-layout>
