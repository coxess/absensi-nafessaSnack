@csrf

<div class="space-y-4">
    <div>
        <x-input-label for="type" :value="__('Type')" />
        <select id="type" name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
            <option value="" disabled @selected(old('type', $leaveRequest->type) === null)>Select Type</option>
            <option value="leave" @selected(old('type', $leaveRequest->type) === 'leave')>Leave (Cuti)</option>
            <option value="permission" @selected(old('type', $leaveRequest->type) === 'permission')>Permission (Izin)</option>
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('type')" />
    </div>

    <div>
        <x-input-label for="leave_date" :value="__('Leave Date')" />
        <x-text-input id="leave_date" name="leave_date" type="date" class="mt-1 block w-full" :value="old('leave_date', $leaveRequest->leave_date?->format('Y-m-d'))" required min="{{ date('Y-m-d') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('leave_date')" />
    </div>

    <div>
        <x-input-label for="reason" :value="__('Reason')" />
        <textarea id="reason" name="reason" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required placeholder="Explain the reason for your leave/permission request...">{{ old('reason', $leaveRequest->reason) }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('reason')" />
    </div>
</div>
