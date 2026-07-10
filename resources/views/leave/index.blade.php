<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                @if (Auth::user()->role === 'admin')
                    {{ __('Leave Monitoring') }}
                @else
                    {{ __('My Leave Requests') }}
                @endif
            </h2>
            @if (Auth::user()->role === 'employee')
                <a href="{{ route('leave-requests.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    {{ __('Create Leave Request') }}
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <!-- Breadcrumbs -->
            <div class="text-sm text-gray-600">
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
                <span class="mx-2">/</span>
                <span>Leave Requests</span>
            </div>

            @if (session('success'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
            @endif

            <!-- Filters -->
            <div class="bg-white shadow sm:rounded-lg">
                <form method="get" action="{{ Auth::user()->role === 'admin' ? route('leave-requests.index') : route('leave-requests.my') }}" class="grid gap-4 p-4 md:grid-cols-4">
                    @if (Auth::user()->role === 'admin')
                        <div>
                            <x-input-label for="keyword" :value="__('Search')" />
                            <x-text-input id="keyword" name="keyword" type="text" class="mt-1 block w-full" :value="$filters['keyword'] ?? ''" placeholder="Code, name, reason..." />
                        </div>
                    @endif

                    <div>
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Status</option>
                            @foreach (['pending', 'approved', 'rejected'] as $statusOption)
                                <option value="{{ $statusOption }}" @selected(($filters['status'] ?? '') === $statusOption)>
                                    {{ ucfirst($statusOption) }}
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

                    <div class="flex items-end gap-2 @if (Auth::user()->role !== 'admin') md:col-start-4 @endif">
                        <x-primary-button class="w-full justify-center">{{ __('Filter') }}</x-primary-button>
                        <a href="{{ Auth::user()->role === 'admin' ? route('leave-requests.index') : route('leave-requests.my') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 text-center">
                            {{ __('Reset') }}
                        </a>
                    </div>
                </form>
            </div>

            <!-- Leave Request Table -->
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            @if (Auth::user()->role === 'admin')
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Employee Code</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Employee Name</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Type</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Leave Date</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Action</th>
                                </tr>
                            @else
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Submission Date</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Leave Date</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Type</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Admin Note</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Action</th>
                                </tr>
                            @endif
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($leaveRequests as $leaveRequest)
                                <tr>
                                    @if (Auth::user()->role === 'admin')
                                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900">{{ $leaveRequest->employee?->employee_code }}</td>
                                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900">{{ $leaveRequest->employee?->full_name }}</td>
                                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ ucfirst($leaveRequest->type) }}</td>
                                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $leaveRequest->leave_date?->format('d M Y') }}</td>
                                        <td class="whitespace-nowrap px-4 py-3 text-sm">
                                            <span class="rounded-full px-2 py-1 text-xs font-semibold 
                                                @if ($leaveRequest->status === 'approved') bg-green-100 text-green-700
                                                @elseif ($leaveRequest->status === 'rejected') bg-red-100 text-red-700
                                                @else bg-yellow-100 text-yellow-700 @endif">
                                                {{ ucfirst($leaveRequest->status) }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3 text-sm">
                                            <a href="{{ route('leave-requests.show', $leaveRequest) }}" class="text-blue-600 hover:underline">Detail</a>
                                        </td>
                                    @else
                                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900">{{ $leaveRequest->created_at?->format('d M Y H:i') }}</td>
                                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900">{{ $leaveRequest->leave_date?->format('d M Y') }}</td>
                                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ ucfirst($leaveRequest->type) }}</td>
                                        <td class="whitespace-nowrap px-4 py-3 text-sm">
                                            <span class="rounded-full px-2 py-1 text-xs font-semibold 
                                                @if ($leaveRequest->status === 'approved') bg-green-100 text-green-700
                                                @elseif ($leaveRequest->status === 'rejected') bg-red-100 text-red-700
                                                @else bg-yellow-100 text-yellow-700 @endif">
                                                {{ ucfirst($leaveRequest->status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600 truncate max-w-xs">{{ $leaveRequest->admin_note ?: '-' }}</td>
                                        <td class="whitespace-nowrap px-4 py-3 text-sm">
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('leave-requests.show', $leaveRequest) }}" class="text-blue-600 hover:underline">Detail</a>
                                                @if ($leaveRequest->status === 'pending')
                                                    <form method="post" action="{{ route('leave-requests.destroy', $leaveRequest) }}" onsubmit="return confirm('Cancel this leave request?')">
                                                        @csrf
                                                        @method('delete')
                                                        <button type="submit" class="text-red-600 hover:underline">Cancel</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-10 text-center text-sm text-gray-500">
                                        @if (Auth::user()->role === 'admin')
                                            {{ __('No leave requests available.') }}
                                        @else
                                            {{ __('No leave requests found.') }}
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $leaveRequests->links() }}
        </div>
    </div>
</x-app-layout>
