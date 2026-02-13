@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 bg-white border-b border-gray-200">
        <h2 class="text-2xl font-bold mb-4">Edit Task</h2>

        <a href="{{ route('tasks.index') }}" class="text-indigo-600 hover:text-indigo-900 mb-4 inline-block">← Back</a>

        <form method="POST" action="{{ route('tasks.update', $task) }}" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title', $task->title) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                @error('title')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" id="description" rows="4" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $task->description) }}</textarea>
                @error('description')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" id="status" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    @foreach (['Pending','In Progress','Completed'] as $s)
                        <option value="{{ $s }}" @selected(old('status', $task->status) === $s)>{{ $s }}</option>
                    @endforeach
                </select>
                @error('status')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="due_date" class="block text-sm font-medium text-gray-700">Due Date</label>
                <input type="date" name="due_date" id="due_date" required value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                @error('due_date')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Update</button>
        </form>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const form = document.querySelector('form');
                const requiredFields = form.querySelectorAll('[required]');
                const dueDateField = document.getElementById('due_date');

                // Set minimum date to today
                const today = new Date().toISOString().split('T')[0];
                dueDateField.setAttribute('min', today);

                // Remove highlight on input
                requiredFields.forEach(field => {
                    field.addEventListener('input', function() {
                        this.classList.remove('field-error');
                    });
                });

                form.addEventListener('submit', function(e) {
                    let isValid = true;
                    let firstInvalidField = null;
                    let errorMessage = '';

                    requiredFields.forEach(field => {
                        field.classList.remove('field-error');
                        if (!field.value.trim()) {
                            field.classList.add('field-error');
                            if (!firstInvalidField) {
                                firstInvalidField = field;
                                errorMessage = 'Please fill in all required fields.';
                            }
                            isValid = false;
                        }
                    });

                    // Validate due date is not in the past
                    if (dueDateField.value && dueDateField.value < today) {
                        dueDateField.classList.add('field-error');
                        if (!firstInvalidField) firstInvalidField = dueDateField;
                        errorMessage = 'Due date cannot be in the past.';
                        isValid = false;
                    }

                    if (!isValid) {
                        e.preventDefault();
                        showToast(errorMessage, 'error');
                        if (firstInvalidField) firstInvalidField.focus();
                        return false;
                    }
                });
            });
        </script>
    </div>
</div>
@endsection
