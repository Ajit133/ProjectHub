<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller {
   
    public function index(Project $project) {
        if (auth()->user()->role !== 'admin' && $project->user_id !== auth()->id()) {
            return response(['message' => 'Unauthorized'], 403);
        }
        return $project->tasks;
    }

    public function store(Request $request, Project $project) {
        if (auth()->user()->role !== 'admin' && $project->user_id !== auth()->id()) {
            return response(['message' => 'Unauthorized'], 403);
        }
        $data = $request->validate([
            'title' => 'required|string',
            'details' => 'nullable|string',
            'status' => 'in:todo,doing,done',
            'due_date' => 'nullable|date'
        ]);
        return $project->tasks()->create($data);
    }

    public function show(Task $task) {
        if (auth()->user()->role !== 'admin' && $task->project->user_id !== auth()->id()) {
            return response(['message' => 'Unauthorized'], 403);
        }
        return $task;
    }

    public function update(Request $request, Task $task) {
        if (auth()->user()->role !== 'admin' && $task->project->user_id !== auth()->id()) {
            return response(['message' => 'Unauthorized'], 403);
        }
        $task->update($request->all());
        return $task;
    }

    public function destroy(Task $task) {
        if (auth()->user()->role !== 'admin' && $task->project->user_id !== auth()->id()) {
            return response(['message' => 'Unauthorized'], 403);
        }
        $task->delete();
        return response(['message' => 'Deleted']);
    }
}