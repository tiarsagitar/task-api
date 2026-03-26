<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Http\Requests\TaskStoreRequest;
use App\Http\Requests\TaskUpdateRequest;
use App\Http\Requests\TaskFilterRequest;

class TaskController extends Controller
{
    public function index(TaskFilterRequest $request)
    {
        $validatedData = $request->validated();

        $limit = $validatedData['per_page'] ?? 10;

        $taskQuery = Task::query();
        
        if (isset($validatedData['status'])) {
            $taskQuery->where('status', $validatedData['status']);
        }
        
        if (isset($validatedData['priority'])) {
            $taskQuery->where('priority', $validatedData['priority']);
        }

        if (isset($validatedData['due_date'])) {
            $taskQuery->whereDate('due_date', $validatedData['due_date']);
        }

        if (isset($validatedData['sort_by'])) {
            $sortBy = $validatedData['sort_by'];
            $sortOrder = $validatedData['sort_order'] ?? 'asc';
            $taskQuery->orderBy($sortBy, $sortOrder);
        }

        $tasks = $taskQuery->paginate($limit)->withQueryString();

        $response = [
            'data' => $tasks->items(),
            'meta' => [
                'current_page' => $tasks->currentPage(),
                'last_page' => $tasks->lastPage(),
                'per_page' => $tasks->perPage(),
                'total' => $tasks->total(),
                'from'  => $tasks->firstItem(),
                'to'    => $tasks->lastItem(),
            ],
        ];

        return response()->json($response);
    }

    public function store(TaskStoreRequest $request)
    {
        $validatedData = $request->validated();

        $task = Task::create($validatedData);

        return response()->json($task, 201);
    }

    public function show($id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }

        return response()->json($task);
    }

    public function update(TaskUpdateRequest $request, $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }

        $validatedData = $request->validated();
        $task->update($validatedData);

        return response()->json($task);
    }

    public function updateStatus(Request $request, $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }

        $request->validate([
            'status' => 'required|in:pending,in_progress,done',
        ]);

        $task->status = $request->input('status');
        $task->save();

        return response()->json($task);
    }

    public function destroy($id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }

        $task->delete();

        return response()->json(['message' => 'Task deleted successfully']);
    }
}
