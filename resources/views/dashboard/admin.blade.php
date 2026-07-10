<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Dashboard') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid gap-4 md:grid-cols-3 xl:grid-cols-6">
                <div class="bg-white p-5 shadow sm:rounded-lg">
                    <p class="text-sm text-gray-500">Total Employees</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $summary['totalEmployees'] }}</p>
                </div>
                <div class="bg-white p-5 shadow sm:rounded-lg">
                    <p class="text-sm text-gray-500">Present Today</p>
                    <p class="mt-2 text-3xl font-semibold text-green-700">{{ $summary['presentToday'] }}</p>
                </div>
                <div class="bg-white p-5 shadow sm:rounded-lg">
                    <p class="text-sm text-gray-500">Late Today</p>
                    <p class="mt-2 text-3xl font-semibold text-amber-600">{{ $summary['lateToday'] }}</p>
                </div>
                <div class="bg-white p-5 shadow sm:rounded-lg">
                    <p class="text-sm text-gray-500">Leave Today</p>
                    <p class="mt-2 text-3xl font-semibold text-blue-700">{{ $summary['leaveToday'] }}</p>
                </div>
                <div class="bg-white p-5 shadow sm:rounded-lg">
                    <p class="text-sm text-gray-500">Permission Today</p>
                    <p class="mt-2 text-3xl font-semibold text-purple-700">{{ $summary['permissionToday'] }}</p>
                </div>
                <div class="bg-white p-5 shadow sm:rounded-lg">
                    <p class="text-sm text-gray-500">Absent Today</p>
                    <p class="mt-2 text-3xl font-semibold text-red-700">{{ $summary['absentToday'] }}</p>
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-2">
                <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h3 class="font-semibold text-gray-900">Recent Attendance</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Employee Name</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Check In</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Check Out</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse ($recentAttendance as $attendanceRecord)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $attendanceRecord->employee?->full_name }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $attendanceRecord->check_in?->format('H:i') ?? '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $attendanceRecord->check_out?->format('H:i') ?? '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ ucfirst($attendanceRecord->status) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-sm text-gray-500">No attendance records found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h3 class="font-semibold text-gray-900">Pending Leave Requests</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Employee</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Type</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Date</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse ($pendingLeaveRequests as $leaveRequest)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $leaveRequest->employee?->full_name }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ ucfirst($leaveRequest->type) }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $leaveRequest->leave_date?->format('d M Y') }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ ucfirst($leaveRequest->status) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-sm text-gray-500">No pending leave requests.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 shadow sm:rounded-lg">
                <h3 class="mb-4 font-semibold text-gray-900">Quick Actions</h3>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('employees.index') }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Employees</a>
                    <a href="{{ route('attendance.index') }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Attendance</a>
                    <a href="{{ url('/leave-requests') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Leave Requests</a>
                    <a href="{{ url('/reports') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Reports</a>
                    <a href="{{ url('/work-schedules') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Work Schedule</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
