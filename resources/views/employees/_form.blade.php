@csrf

@if ($employee->exists)
    @method('put')
@endif

@if (! $employee->exists)
    <div>
        <x-input-label for="employee_code" :value="__('Employee Code')" />
        <x-text-input id="employee_code" name="employee_code" type="text" class="mt-1 block w-full" :value="old('employee_code', $employee->employee_code)" required />
        <x-input-error class="mt-2" :messages="$errors->get('employee_code')" />
    </div>

    <div>
        <x-input-label for="username" :value="__('Username')" />
        <x-text-input id="username" name="username" type="text" class="mt-1 block w-full" :value="old('username')" required />
        <x-input-error class="mt-2" :messages="$errors->get('username')" />
    </div>

    <div>
        <x-input-label for="password" :value="__('Password')" />
        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required />
        <x-input-error class="mt-2" :messages="$errors->get('password')" />
    </div>
@else
    <div>
        <x-input-label for="employee_code" :value="__('Employee Code')" />
        <x-text-input id="employee_code" type="text" class="mt-1 block w-full bg-gray-100" :value="$employee->employee_code" disabled />
    </div>

    <div>
        <x-input-label for="username" :value="__('Username')" />
        <x-text-input id="username" type="text" class="mt-1 block w-full bg-gray-100" :value="$employee->user?->username" disabled />
    </div>
@endif

<div>
    <x-input-label for="full_name" :value="__('Full Name')" />
    <x-text-input id="full_name" name="full_name" type="text" class="mt-1 block w-full" :value="old('full_name', $employee->full_name)" required />
    <x-input-error class="mt-2" :messages="$errors->get('full_name')" />
</div>

<div>
    <x-input-label for="position" :value="__('Position')" />
    <x-text-input id="position" name="position" type="text" class="mt-1 block w-full" :value="old('position', $employee->position)" required />
    <x-input-error class="mt-2" :messages="$errors->get('position')" />
</div>

<div>
    <x-input-label for="phone" :value="__('Phone')" />
    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $employee->phone)" />
    <x-input-error class="mt-2" :messages="$errors->get('phone')" />
</div>

<div>
    <x-input-label for="address" :value="__('Address')" />
    <textarea id="address" name="address" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('address', $employee->address) }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('address')" />
</div>

<div>
    <x-input-label for="status" :value="__('Status')" />
    <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
        <option value="active" @selected(old('status', $employee->status ?: 'active') === 'active')>Active</option>
        <option value="inactive" @selected(old('status', $employee->status) === 'inactive')>Inactive</option>
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('status')" />
</div>

<div class="flex items-center gap-3">
    <x-primary-button>{{ __('Save') }}</x-primary-button>
    <a href="{{ route('employees.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
        {{ __('Cancel') }}
    </a>
</div>
