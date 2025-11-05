<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(request $request)
    {
        $query = Task::query();
        $filter = $request->get('filter','all');
        if ($filter === 'completed') {
           $query->where('is_completed', 1)->get();
        } elseif ($filter === 'pending') {
           $query->where('is_completed', 0)->get();
        }
            
       
       $tasks = $query->get();
       return view('pages.viewtask', compact('tasks','filter')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'is_completed' => 'required|boolean',
        ]);
        Task::create($validated);
        return redirect()->route('tasks.index')->with('success', 'Task added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(request $request , Task $task)
    {    $filter = $request->get('option');
       if ($filter === 'completed') {
           $tasks = Task::where('is_completed', true)->get();
       } elseif ($filter === 'pending') {
           $tasks = Task::where('is_completed', false)->get();
       } else {
            $tasks = Task::all();
            
       }
        $task = Task::findOrFail($task->id); // will contain the full data of a single task
        return view('pages.edittask', compact('task','filter'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'is_completed' => 'required|boolean',
        ]);
        $task->update($validated);
        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }
}
