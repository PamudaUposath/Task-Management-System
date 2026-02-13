@extends('layouts.app')

@section('title', 'Edit User Role')

@section('content')
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 bg-white border-b border-gray-200">
        <h2 class="text-2xl font-bold mb-4">Edit User Role</h2>

        <a href="{{ route('admin.users.index') }}" class="text-indigo-600 hover:text-indigo-900 mb-4 inline-block">← Back</a>

        <div class="mb-4">
            <strong>{{ $user->name }}</strong><br>
            {{ $user->email }}
        </div>

        <form method="POST" action="{{ route('admin.users.update', $user) }}" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                <select name="role" id="role" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="user" @selected($user->role === 'user')>user</option>
                    <option value="admin" @selected($user->role === 'admin')>admin</option>
                </select>
                @error('role')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Update Role</button>
        </form>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const form = document.querySelector('form');
                const requiredFields = form.querySelectorAll('[required]');

                // Remove highlight on input/change
                requiredFields.forEach(field => {
                    field.addEventListener('change', function() {
                        this.classList.remove('field-error');
                    });
                });

                form.addEventListener('submit', function(e) {
                    let isValid = true;
                    let firstInvalidField = null;

                    requiredFields.forEach(field => {
                        field.classList.remove('field-error');
                        if (!field.value.trim()) {
                            field.classList.add('field-error');
                            if (!firstInvalidField) firstInvalidField = field;
                            isValid = false;
                        }
                    });

                    if (!isValid) {
                        e.preventDefault();
                        showToast('Please select a role.', 'error');
                        if (firstInvalidField) firstInvalidField.focus();
                        return false;
                    }
                });
            });
        </script>
    </div>
</div>
@endsection
