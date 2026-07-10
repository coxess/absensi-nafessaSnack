<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Monthly Report') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="text-sm text-gray-600">
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('reports.attendance') }}" class="text-blue-600 hover:underline">Reports</a>
                <span class="mx-2">/</span>
                <span>Monthly</span>
            </div>

            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('reports.attendance') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Attendance</a>
                <a href="{{ route('reports.daily') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Daily</a>
            </div>

            <div class="bg-white shadow sm:rounded-lg">
                <form method="get" action="{{ route('reports.monthly') }}" class="grid gap-4 p-4 md:grid-cols-4">
                    <div>
                        <x-input-label for="month" :value="__('Month')" />
                        <select id="month" name="month" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @for ($month = 1; $month <= 12; $month++)
                                <option value="{{ $month }}" @selected((int) $filters['month'] === $month)>{{ DateTime::createFromFormat('!m', (string) $month)->format('F') }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <x-input-label for="year" :value="__('Year')" />
                        <x-text-input id="year" name="year" type="number" min="2000" max="2100" class="mt-1 block w-full" :value="$filters['year']" />
                    </div>
                    <div class="flex items-end gap-2">
                        <x-primary-button>{{ __('Generate') }}</x-primary-button>
                        <a href="{{ route('reports.monthly') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Reset</a>
                    </div>
                </form>
            </div>

            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Employee Code</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Employee Name</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Present</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Late</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Leave</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Permission</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Absent</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($report as $row)
                                <tr>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900">{{ $row['employee']?->employee_code ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900">{{ $row['employee']?->full_name ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $row['total_present'] }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $row['total_late'] }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $row['total_leave'] }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $row['total_permission'] }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $row['total_absent'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-10 text-center text-sm text-gray-500">No attendance data available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
