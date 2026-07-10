<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Attendance History') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
            @endif

            @if ($errors->has('attendance'))
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-700">{{ $errors->first('attendance') }}</div>
            @endif

            <div class="grid gap-4 md:grid-cols-3">
                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <p class="text-sm font-medium text-gray-500">Check In</p>
                    <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $todayAttendance?->check_in?->format('H:i') ?? '-' }}</p>
                </div>
                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <p class="text-sm font-medium text-gray-500">Check Out</p>
                    <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $todayAttendance?->check_out?->format('H:i') ?? '-' }}</p>
                </div>
                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <p class="text-sm font-medium text-gray-500">Status</p>
                    <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $todayAttendance ? ucfirst($todayAttendance->status) : '-' }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <form method="post" action="{{ route('attendance.check-in') }}">
                    @csrf
                    <x-primary-button>{{ __('Check In') }}</x-primary-button>
                </form>
                <form method="post" action="{{ route('attendance.check-out') }}">
                    @csrf
                    <button type="submit" class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
                        {{ __('Check Out') }}
                    </button>
                </form>
            </div>

            <div class="bg-white shadow sm:rounded-lg">
                <form method="get" action="{{ route('attendance.history') }}" class="grid gap-4 p-4 md:grid-cols-3">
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
                        <a href="{{ route('attendance.history') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            {{ __('Reset') }}
                        </a>
                    </div>
                </form>
            </div>

            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Date</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Check In</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Check Out</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Working Hours</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($attendanceRecords as $attendanceRecord)
                                <tr>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900">{{ $attendanceRecord->attendance_date?->format('d M Y') }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $attendanceRecord->check_in?->format('H:i') ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $attendanceRecord->check_out?->format('H:i') ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $attendanceRecord->work_duration ?? '-' }} {{ $attendanceRecord->work_duration ? 'minutes' : '' }}</td>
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
