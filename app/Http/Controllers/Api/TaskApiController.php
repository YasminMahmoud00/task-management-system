<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskApiController extends Controller
{
    public function index()
    {
        return response()->json(Task::latest()->get(), 200);
    }

    public function show($id)
    {
        return response()->json(Task::findOrFail($id), 200);
    }

    public function store(Request $request)
    {
        $task = Task::create($request->all());
        return response()->json(['message' => 'Task created', 'task' => $task], 201);
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->update($request->all());
        return response()->json(['message' => 'Task updated', 'task' => $task], 200);
    }

    public function destroy($id)
    {
        Task::findOrFail($id)->delete();
        return response()->json(['message' => 'Task deleted'], 200);
    }
}
