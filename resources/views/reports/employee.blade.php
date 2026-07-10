<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Employee Report') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="text-sm text-gray-600">
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('reports.attendance') }}" class="text-blue-600 hover:underline">Reports</a>
                <span class="mx-2">/</span>
                <span>{{ $employee->full_name }}</span>
            </div>

            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            <div class="bg-white p-5 shadow sm:rounded-lg">
                <p class="text-sm font-medium text-gray-500">Employee</p>
                <p class="mt-1 text-xl font-semibold text-gray-900">{{ $employee->employee_code }} - {{ $employee->full_name }}</p>
                <p class="mt-1 text-sm text-gray-600">{{ $employee->position }}</p>
            </div>

            <div class="bg-white shadow sm:rounded-lg">
                <form method="get" action="{{ route('reports.employee', $employee) }}" class="grid gap-4 p-4 md:grid-cols-4">
                    <div>
                        <x-input-label for="employee_picker" :value="__('Employee')" />
                        <select id="employee_picker" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" onchange="if (this.value) window.location.href = this.value;">
                            @foreach ($employees as $employeeOption)
                                <option value="{{ route('reports.employee', $employeeOption) }}" @selected($employeeOption->id === $employee->id)>
                                    {{ $employeeOption->employee_code }} - {{ $employeeOption->full_name }}
                                </option>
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
                        <a href="{{ route('reports.employee', $employee) }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Reset</a>
                    </div>
                </form>
            </div>

            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Attendance Date</th>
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
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $attendanceRecord->check_in?->format('H:i') ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $attendanceRecord->check_out?->format('H:i') ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $attendanceRecord->work_duration ? $attendanceRecord->work_duration.' minutes' : '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm">{{ ucfirst($attendanceRecord->status) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-10 text-center text-sm text-gray-500">No attendance records found.</td>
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
