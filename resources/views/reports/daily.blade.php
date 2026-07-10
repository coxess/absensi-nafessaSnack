<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Daily Report') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="text-sm text-gray-600">
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('reports.attendance') }}" class="text-blue-600 hover:underline">Reports</a>
                <span class="mx-2">/</span>
                <span>Daily</span>
            </div>

            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('reports.attendance') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Attendance</a>
                <a href="{{ route('reports.monthly') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Monthly</a>
            </div>

            <div class="bg-white shadow sm:rounded-lg">
                <form method="get" action="{{ route('reports.daily') }}" class="grid gap-4 p-4 md:grid-cols-3">
                    <div>
                        <x-input-label for="date" :value="__('Date')" />
                        <x-text-input id="date" name="date" type="date" class="mt-1 block w-full" :value="$filters['date']" />
                    </div>
                    <div class="flex items-end gap-2">
                        <x-primary-button>{{ __('Generate') }}</x-primary-button>
                        <a href="{{ route('reports.daily') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Reset</a>
                    </div>
                </form>
            </div>

            @if (($report['total_present'] + $report['total_late'] + $report['total_leave'] + $report['total_permission'] + $report['total_absent']) === 0)
                <div class="bg-white p-10 text-center text-sm text-gray-500 shadow sm:rounded-lg">No attendance data available.</div>
            @endif

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
                @foreach ([
                    'Total Employees' => $report['total_employees'],
                    'Total Present' => $report['total_present'],
                    'Total Late' => $report['total_late'],
                    'Total Leave' => $report['total_leave'],
                    'Total Permission' => $report['total_permission'],
                    'Total Absent' => $report['total_absent'],
                ] as $label => $value)
                    <div class="bg-white p-5 shadow sm:rounded-lg">
                        <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
                        <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $value }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
