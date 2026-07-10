<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Leave Request') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <!-- Breadcrumbs -->
            <div class="text-sm text-gray-600">
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('leave-requests.my') }}" class="text-blue-600 hover:underline">Leave Requests</a>
                <span class="mx-2">/</span>
                <span>Create</span>
            </div>

            <div class="bg-white p-6 overflow-hidden shadow sm:rounded-lg">
                <form method="post" action="{{ route('leave-requests.store') }}" class="space-y-6">
                    @include('leave._form')

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Submit Request') }}</x-primary-button>
                        <a href="{{ route('leave-requests.my') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            {{ __('Cancel') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
