@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 bg-white border-b border-gray-200">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold">My Tasks</h2>
            <a href="{{ route('tasks.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">+ Create Task</a>
        </div>



        @forelse ($tasks as $task)
            <div class="border border-gray-200 rounded-lg p-4 mb-4">
                <h3 class="text-lg font-semibold">{{ $task->title }}</h3>
                <p class="text-gray-600 mb-2">{{ $task->description }}</p>
                <div class="flex justify-between text-sm text-gray-500 mb-2">
                    <span>Status: {{ $task->status }}</span>
                    <span>Due: {{ $task->due_date ? $task->due_date->format('Y-m-d') : 'No due date' }}</span>
                </div>
                <div>
                    <a href="{{ route('tasks.edit', $task) }}" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</a>
                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Delete this task?')" class="text-red-600 hover:text-red-900">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-500">No tasks yet.</p>
        @endforelse
    </div>
</div>
@endsection
