<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Employee') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 text-sm text-gray-600">
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('employees.index') }}" class="text-blue-600 hover:underline">Employees</a>
                <span class="mx-2">/</span>
                <span>Edit</span>
            </div>

            <div class="bg-white shadow sm:rounded-lg">
                <form method="post" action="{{ route('employees.update', $employee) }}" class="p-6 space-y-6">
                    @include('employees._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
