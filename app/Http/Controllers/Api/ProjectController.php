<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller {
    public function index(Request $request) {
        if ($request->user()->role === 'admin') {
            return Project::all();
        }
        return Project::where('user_id', $request->user()->id)->get();
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'deadline' => 'nullable|date'
        ]);

        return Project::create($data + ['user_id' => $request->user()->id]);
    }

    public function show(Project $project) {
        if (auth()->user()->role !== 'admin' && $project->user_id !== auth()->id()) {
            return response(['message' => 'Unauthorized'], 403);
        }
        return $project;
    }

    public function update(Request $request, Project $project) {
        if (auth()->user()->role !== 'admin' && $project->user_id !== auth()->id()) {
            return response(['message' => 'Unauthorized'], 403);
        }
        $project->update($request->validate(['title' => 'string', 'description' => 'nullable', 'deadline' => 'nullable']));
        return $project;
    }

    public function destroy(Project $project) {
        if (auth()->user()->role !== 'admin' && $project->user_id !== auth()->id()) {
            return response(['message' => 'Unauthorized'], 403);
        }
        $project->delete();
        return response(['message' => 'Deleted']);
    }
}