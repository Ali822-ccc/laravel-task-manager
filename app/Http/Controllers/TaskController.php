<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
{
    $tasks = Task::latest()->get();
    $total = $tasks->count();
    $completed = $tasks->where('status', 'Completed')->count();
    $pending = $tasks->where('status', 'Pending')->count();

    return view('tasks.index', compact('tasks', 'total', 'completed', 'pending'));
}

    public function store(Request $request)
    {
        
        if (!auth()->user()->can('create tasks')) {
            abort(403);
        }

        $request->validate(['title' => 'required']);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Task successfully added!');
    }

    public function destroy(Task $task)
{
    if (!auth()->user()->can('delete tasks')) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $task->delete();

    
    return response()->json([
        'total' => \App\Models\Task::count(),
        'completed' => \App\Models\Task::where('status', 'Completed')->count(),
        'pending' => \App\Models\Task::where('status', 'Pending')->count()
    ]);
}



public function update(Request $request, Task $task)
{
    $request->validate([
        'title' => 'required',
    ]);

    $task->update([
        'title' => $request->title,
        'description' => $request->description,
    ]);

    return back()->with('success', 'Task updated successfully!');
}


public function updateStatus(Task $task) {
    if (auth()->user()->hasRole('Viewer')) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    $task->status = ($task->status == 'Pending') ? 'Completed' : 'Pending';
    $task->save();

    
    $completed = \App\Models\Task::where('status', 'Completed')->count();
    $pending = \App\Models\Task::where('status', 'Pending')->count();

    return response()->json([
        'status' => $task->status,
        'completed' => $completed,
        'pending' => $pending
    ]);
}


public function getTasksApi()
{
    
    $tasks = \App\Models\Task::with('user')->get();

    
    return response()->json([
        'success' => true,
        'message' => 'Tasks fetched successfully',
        'data' => $tasks
    ], 200);
}
}