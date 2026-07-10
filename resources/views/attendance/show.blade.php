<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Attendance Detail') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <dl class="grid gap-4 md:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Employee</dt>
                        <dd class="text-sm text-gray-900">{{ $attendanceRecord->employee?->employee_code }} - {{ $attendanceRecord->employee?->full_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Date</dt>
                        <dd class="text-sm text-gray-900">{{ $attendanceRecord->attendance_date?->format('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Check In</dt>
                        <dd class="text-sm text-gray-900">{{ $attendanceRecord->check_in?->format('H:i') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Check Out</dt>
                        <dd class="text-sm text-gray-900">{{ $attendanceRecord->check_out?->format('H:i') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="text-sm text-gray-900">{{ ucfirst($attendanceRecord->status) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Working Duration</dt>
                        <dd class="text-sm text-gray-900">{{ $attendanceRecord->work_duration ?? '-' }} {{ $attendanceRecord->work_duration ? 'minutes' : '' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Work Schedule</dt>
                        <dd class="text-sm text-gray-900">
                            {{ $attendanceRecord->workSchedule?->check_in_time }} - {{ $attendanceRecord->workSchedule?->check_out_time }}
                            ({{ $attendanceRecord->workSchedule?->late_tolerance }} minutes tolerance)
                        </dd>
                    </div>
                </dl>
            </div>

            <a href="{{ route('attendance.index') }}" class="inline-flex rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                {{ __('Back') }}
            </a>
        </div>
    </div>
</x-app-layout>
