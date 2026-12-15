<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{


    public function dashboard()
{
    $tasks = auth()->user()->tasks();

    $totalTasks = $tasks->count();

    $pendingTasks = auth()->user()->tasks()
        ->where('status', 'pending')->count();

    $inProgressTasks = auth()->user()->tasks()
        ->where('status', 'in_progress')->count();

    $completedTasks = auth()->user()->tasks()
        ->where('status', 'completed')->count();

    return view('dashboard', compact(
        'totalTasks',
        'pendingTasks',
        'inProgressTasks',
        'completedTasks'
    ));
}


    public function index(Request $request)
{
    $query = auth()->user()->tasks();

    // Search
    if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    // Filter by Status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $tasks = $query->get();

    return view('tasks.index', compact('tasks'));
}

public function create()
{
    return view('tasks.create');
}

    public function edit($id)
    {
        $task = auth()->user()->tasks()->findOrFail($id);
    
        return view('tasks.edit', compact('task'));
    }


    public function update(Request $request, $id)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'status' => 'required|in:pending,in_progress,completed',
        'due_date' => 'nullable|date',
    ]);

    $task = auth()->user()->tasks()->findOrFail($id);

    $task->update($validated);

    return redirect()->route('tasks.index');
}


public function destroy($id)
{
    $task = auth()->user()->tasks()->findOrFail($id);
    $task->delete();

    return redirect()->route('tasks.index');
}


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
            'due_date' => 'nullable|date',
        ]);

        auth()->user()->tasks()->create($validated);

        return redirect()->route('tasks.index');
    }
}