@php
    $statusClasses = [
        'present' => 'bg-green-100 text-green-700',
        'late' => 'bg-orange-100 text-orange-700',
        'leave' => 'bg-blue-100 text-blue-700',
        'permission' => 'bg-purple-100 text-purple-700',
        'absent' => 'bg-red-100 text-red-700',
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Attendance Report') }}</h2>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('reports.daily') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Daily</a>
                <a href="{{ route('reports.monthly') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Monthly</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="text-sm text-gray-600">
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
                <span class="mx-2">/</span>
                <span>Reports</span>
            </div>

            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            <div class="grid gap-4 md:grid-cols-4 lg:grid-cols-7">
                @foreach ([
                    'Total Employees' => $summary['total_employees'],
                    'Total Attendance' => $summary['total_attendance'],
                    'Present' => $summary['total_present'],
                    'Late' => $summary['total_late'],
                    'Leave' => $summary['total_leave'],
                    'Permission' => $summary['total_permission'],
                    'Absent' => $summary['total_absent'],
                ] as $label => $value)
                    <div class="bg-white p-4 shadow sm:rounded-lg">
                        <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
                        <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            <div class="bg-white shadow sm:rounded-lg">
                <form method="get" action="{{ route('reports.attendance') }}" class="grid gap-4 p-4 md:grid-cols-6">
                    <div>
                        <x-input-label for="keyword" :value="__('Search')" />
                        <x-text-input id="keyword" name="keyword" type="text" class="mt-1 block w-full" :value="$filters['keyword'] ?? ''" placeholder="Code or name" />
                    </div>
                    <div>
                        <x-input-label for="employee" :value="__('Employee')" />
                        <select id="employee" name="employee" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Employees</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" @selected((string) ($filters['employee'] ?? '') === (string) $employee->id)>
                                    {{ $employee->employee_code }} - {{ $employee->full_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Status</option>
                            @foreach (['present', 'late', 'leave', 'permission', 'absent'] as $status)
                                <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="start_date" :value="__('Start Date')" />
                        <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="$filters['start_date'] ?? ''" />
                    </div>
                    <div>
                        <x-input-label for="end_date" :value="__('End Date')" />
                        <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="$filters['end_date'] ?? ''" />
                    </div>
                    <div class="flex items-end gap-2">
                        <x-primary-button>{{ __('Filter') }}</x-primary-button>
                        <a href="{{ route('reports.attendance') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Reset</a>
                    </div>
                </form>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('reports.attendance.export.pdf', request()->query()) }}" class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Export PDF</a>
                <a href="{{ route('reports.attendance.export.excel', request()->query()) }}" class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">Export Excel</a>
            </div>

            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Attendance Date</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Employee Code</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Employee Name</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Position</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Check In</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Check Out</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Working Duration</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($attendanceRecords as $attendanceRecord)
                                <tr>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900">{{ $attendanceRecord->attendance_date?->format('d M Y') }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900">{{ $attendanceRecord->employee?->employee_code }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900">{{ $attendanceRecord->employee?->full_name }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $attendanceRecord->employee?->position }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $attendanceRecord->check_in?->format('H:i') ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $attendanceRecord->check_out?->format('H:i') ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $attendanceRecord->work_duration ? $attendanceRecord->work_duration.' minutes' : '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm">
                                        <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $statusClasses[$attendanceRecord->status] ?? 'bg-gray-100 text-gray-700' }}">{{ ucfirst($attendanceRecord->status) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-10 text-center text-sm text-gray-500">No attendance records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $attendanceRecords->links() }}
        </div>
    </div>
</x-app-layout>
