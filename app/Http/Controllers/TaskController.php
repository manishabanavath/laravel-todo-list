<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    // Show all tasks
    public function index()
    {
        $tasks = Task::latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    // Store new task
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required'
        ]);

        Task::create([
            'title' => $request->title
        ]);

        return redirect()->back();
    }
    public function destroy($id)
{
    $task = Task::findOrFail($id);
    $task->delete();

    return redirect()->back();
}
public function complete($id)
{
    $task = Task::findOrFail($id);
    $task->is_completed = true;
    $task->save();

    return redirect()->back();
}
}