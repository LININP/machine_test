<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::all();

        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();

        return view('tasks.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'pending',
            'due_date' => $request->due_date,
            'owner_id' => auth()->id(),
        ]);

        // Owner
        $task->users()->attach(
            auth()->id(),
            ['responsibility' => 'owner']
        );

        // Contributors
        if ($request->users) {
            foreach ($request->users as $user) {
                $task->users()->attach(
                    $user,
                    ['responsibility' => 'contributor']
                );
            }
        }

        return redirect()
                ->route('tasks.index')
                ->with('success', 'Task Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $users = User::all();

        return view(
            'tasks.edit',
            compact('task', 'users')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'required|max:255',
            'due_date' => 'required|date',
            'status' => 'required',
        ]);

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'due_date' => $request->due_date,
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task Updated Successfully');
    }

    /*
     * Remove the specified resource from storage.
     */

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task Archived Successfully');
    }

    // public function destroy(Task $task)
    // {
    //     // Business Rule
    //     if ($task->users()->count() > 1) {
    //         return back()->with(
    //             'error',
    //             'Task cannot be deleted because multiple users are assigned.'
    //         );
    //     }

    //     $task->delete();

    //     return redirect()
    //         ->route('tasks.index')
    //         ->with('success', 'Task Archived Successfully');
    // }

    // public function archived()
    // {
    //     $tasks = Task::onlyTrashed()->get();

    //     return view(
    //         'tasks.archived',
    //         compact('tasks')
    //     );
    // }

    public function archived()
    {
        $tasks = Task::onlyTrashed()->get();

        return view(
            'tasks.archived',
            compact('tasks')
        );
    }

    public function restore($id)
    {
        Task::withTrashed()
            ->findOrFail($id)
            ->restore();

        return redirect()
            ->route('tasks.archived')
            ->with('success', 'Task Restored');
    }
}
