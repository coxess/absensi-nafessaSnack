<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Leave Request Detail') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <!-- Breadcrumbs -->
            <div class="text-sm text-gray-600">
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
                <span class="mx-2">/</span>
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('leave-requests.index') }}" class="text-blue-600 hover:underline">Leave Requests</a>
                @else
                    <a href="{{ route('leave-requests.my') }}" class="text-blue-600 hover:underline">Leave Requests</a>
                @endif
                <span class="mx-2">/</span>
                <span>Detail #{{ $leaveRequest->id }}</span>
            </div>

            @if (session('success'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow sm:rounded-lg">
                <!-- Status Header Banner -->
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between
                    @if ($leaveRequest->status === 'approved') bg-green-50
                    @elseif ($leaveRequest->status === 'rejected') bg-red-50
                    @else bg-yellow-50 @endif">
                    <span class="text-sm font-medium text-gray-600">
                        {{ __('Status') }}
                    </span>
                    <span class="rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wider
                        @if ($leaveRequest->status === 'approved') bg-green-200 text-green-800
                        @elseif ($leaveRequest->status === 'rejected') bg-red-200 text-red-800
                        @else bg-yellow-200 text-yellow-800 @endif">
                        {{ ucfirst($leaveRequest->status) }}
                    </span>
                </div>

                <div class="p-6 space-y-6">
                    <!-- Employee Details (Admin & Employee views) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-b border-gray-100 pb-6">
                        <div>
                            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ __('Employee Code') }}</span>
                            <span class="text-sm font-medium text-gray-900">{{ $leaveRequest->employee?->employee_code }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ __('Employee Name') }}</span>
                            <span class="text-sm font-medium text-gray-900">{{ $leaveRequest->employee?->full_name }}</span>
                        </div>
                    </div>

                    <!-- Leave Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ __('Leave Type') }}</span>
                            <span class="text-sm font-medium text-gray-900">{{ ucfirst($leaveRequest->type) }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ __('Leave Date') }}</span>
                            <span class="text-sm font-medium text-gray-900">{{ $leaveRequest->leave_date?->format('d M Y') }}</span>
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ __('Reason') }}</span>
                        <div class="mt-1 text-sm text-gray-800 bg-gray-50 rounded-md p-3 border border-gray-100 whitespace-pre-line">
                            {{ $leaveRequest->reason }}
                        </div>
                    </div>

                    <!-- Admin Note -->
                    @if ($leaveRequest->status !== 'pending' || $leaveRequest->admin_note)
                        <div class="border-t border-gray-100 pt-6">
                            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ __('Admin Note') }}</span>
                            <div class="mt-1 text-sm text-gray-800 bg-gray-50 rounded-md p-3 border border-gray-100 whitespace-pre-line">
                                {{ $leaveRequest->admin_note ?: '-' }}
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-t border-gray-100 pt-6 text-xs text-gray-500">
                        <div>
                            <span>{{ __('Submitted at') }}:</span>
                            <span class="font-medium">{{ $leaveRequest->created_at?->format('d M Y H:i:s') }}</span>
                        </div>
                        <div>
                            <span>{{ __('Last updated') }}:</span>
                            <span class="font-medium">{{ $leaveRequest->updated_at?->format('d M Y H:i:s') }}</span>
                        </div>
                    </div>

                    <!-- Action Panel for Admin if request is pending -->
                    @if (Auth::user()->role === 'admin' && $leaveRequest->status === 'pending')
                        <div class="border-t border-gray-100 pt-6" x-data="{ adminNote: '' }">
                            <h3 class="text-sm font-bold text-gray-800 mb-4">{{ __('Process Request') }}</h3>

                            <div class="mb-4">
                                <x-input-label for="admin_note" :value="__('Admin Note (Optional)')" />
                                <textarea id="admin_note" x-model="adminNote" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Provide notes or reasons for approval/rejection..."></textarea>
                            </div>

                            <div class="flex items-center gap-4">
                                <form method="post" action="{{ route('leave-requests.approve', $leaveRequest->id) }}" onsubmit="return confirm('Approve this leave request?')">
                                    @csrf
                                    @method('put')
                                    <input type="hidden" name="admin_note" x-bind:value="adminNote">
                                    <button type="submit" class="rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700 shadow-sm">
                                        {{ __('Approve') }}
                                    </button>
                                </form>

                                <form method="post" action="{{ route('leave-requests.reject', $leaveRequest->id) }}" onsubmit="return confirm('Reject this leave request?')">
                                    @csrf
                                    @method('put')
                                    <input type="hidden" name="admin_note" x-bind:value="adminNote">
                                    <button type="submit" class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700 shadow-sm">
                                        {{ __('Reject') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                    <!-- Cancel Panel for Employee if request is pending -->
                    @if (Auth::user()->role === 'employee' && $leaveRequest->status === 'pending')
                        <div class="border-t border-gray-100 pt-6 flex justify-end">
                            <form method="post" action="{{ route('leave-requests.destroy', $leaveRequest->id) }}" onsubmit="return confirm('Cancel this leave request?')">
                                @csrf
                                @method('delete')
                                <button type="submit" class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700 shadow-sm">
                                    {{ __('Cancel Request') }}
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
