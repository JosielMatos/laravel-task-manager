<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $sort = $request->get('sort', 'asc');

        $query = Task::where('user_id', auth()->id());
        
        if ($sort) {
            $query->orderBy('due_date', $sort);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        
        $tasks = $query->paginate(10)->withQueryString();
        return view('tasks.index', compact('tasks', 'sort'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        $data['user_id'] = auth()->id();

        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'Tarefa criada.');
    }

    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'is_completed' => 'nullable|boolean',
        ]);

        // checkbox handling
        $data['is_completed'] = $request->has('is_completed');

        $task->update($data);
        return redirect()->route('tasks.index')->with('success', 'Tarefa atualizada.');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Tarefa removida.');
    }
}
