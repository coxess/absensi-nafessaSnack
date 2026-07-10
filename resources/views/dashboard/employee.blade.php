<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Dashboard') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid gap-4 md:grid-cols-3">
                <div class="bg-white p-5 shadow sm:rounded-lg">
                    <p class="text-sm text-gray-500">Check In Time</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $todayAttendance?->check_in?->format('H:i') ?? '-' }}</p>
                </div>
                <div class="bg-white p-5 shadow sm:rounded-lg">
                    <p class="text-sm text-gray-500">Check Out Time</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $todayAttendance?->check_out?->format('H:i') ?? '-' }}</p>
                </div>
                <div class="bg-white p-5 shadow sm:rounded-lg">
                    <p class="text-sm text-gray-500">Attendance Status</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $todayAttendance ? ucfirst($todayAttendance->status) : '-' }}</p>
                </div>
            </div>

            <div class="bg-white p-6 shadow sm:rounded-lg">
                <h3 class="mb-4 font-semibold text-gray-900">Today's Working Schedule</h3>
                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <p class="text-sm text-gray-500">Working Hour Start</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $workSchedule?->check_in_time ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Working Hour End</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $workSchedule?->check_out_time ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Late Tolerance</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $workSchedule?->late_tolerance ?? '-' }} minutes</p>
                    </div>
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
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Date</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Check In</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Check Out</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse ($recentAttendance as $attendanceRecord)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $attendanceRecord->attendance_date?->format('d M Y') }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $attendanceRecord->check_in?->format('H:i') ?? '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $attendanceRecord->check_out?->format('H:i') ?? '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ ucfirst($attendanceRecord->status) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-sm text-gray-500">No attendance history available.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h3 class="font-semibold text-gray-900">My Leave Requests</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Leave Date</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Type</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse ($myLeaveRequests as $leaveRequest)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $leaveRequest->leave_date?->format('d M Y') }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ ucfirst($leaveRequest->type) }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ ucfirst($leaveRequest->status) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-4 py-8 text-center text-sm text-gray-500">No leave requests found.</td>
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
                    <form method="post" action="{{ route('attendance.check-in') }}">
                        @csrf
                        <x-primary-button>{{ __('Check In') }}</x-primary-button>
                    </form>
                    <form method="post" action="{{ route('attendance.check-out') }}">
                        @csrf
                        <button type="submit" class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">Check Out</button>
                    </form>
                    <a href="{{ route('attendance.history') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Attendance History</a>
                    <a href="{{ url('/leave-requests/my') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Leave Request</a>
                    <a href="{{ route('profile.edit') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Profile</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
