<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        abort_if(auth()->user()->role === 'admin', 403);
        $tasks = auth()->user()->tasks()->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        abort_if(auth()->user()->role === 'admin', 403);
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->role === 'admin', 403);
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'description' => ['required','string','max:1000'],
            'status' => ['required','in:Pending,In Progress,Completed'],
            'due_date' => ['required','date','after_or_equal:today'],
        ]);

        $data['user_id'] = auth()->id();

        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'Task created');
    }

    public function edit(Task $task)
    {
        abort_if(auth()->user()->role === 'admin', 403);
        abort_unless($task->user_id === auth()->id(), 403);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        abort_if(auth()->user()->role === 'admin', 403);
        abort_unless($task->user_id === auth()->id(), 403);

        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'description' => ['required','string','max:1000'],
            'status' => ['required','in:Pending,In Progress,Completed'],
            'due_date' => ['required','date','after_or_equal:today'],
        ]);

        $task->update($data);

        return redirect()->route('tasks.index')->with('success', 'Task updated');
    }

    public function destroy(Task $task)
    {
        abort_if(auth()->user()->role === 'admin', 403);
        abort_unless($task->user_id === auth()->id(), 403);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted');
    }
}
