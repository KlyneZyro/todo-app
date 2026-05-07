<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // index() — Shows the list of tasks (filtered by status if provided)
    public function index(Request $request)
    {
        // Get the 'status' from the URL query string: e.g. /tasks?status=todo
        $status = $request->query('status');

        // Start building the query
        $query = Task::with('category')->latest();

        // If a status filter is provided, apply it
        if ($status && in_array($status, ['todo', 'in_progress', 'completed', 'submitted'])) {
            $query->where('status', $status);
        }

        // Also allow filtering by priority
        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        // Also allow searching by title
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // paginate(10) = show 10 tasks per page (Eloquent pagination)
        $tasks = $query->paginate(10);

        // Get all categories for the filter dropdown
        $categories = Category::all();

        return view('tasks.index', compact('tasks', 'status', 'categories'));
    }

    // create() — Shows the form to add a new task
    public function create()
    {
        $categories = Category::all(); // Pass categories for the dropdown
        return view('tasks.create', compact('categories'));
    }

    // store() — Saves a new task to the database
    public function store(Request $request)
    {
        // Validate the form inputs
        $validated = $request->validate([
            'title'       => 'required|string|max:255',   // Required, text, max 255 chars
            'description' => 'nullable|string',            // Optional
            'status'      => 'required|in:todo,in_progress,completed,submitted',
            'priority'    => 'required|in:low,medium,high',
            'due_date'    => 'nullable|date',              // Optional, must be a valid date
            'category_id' => 'nullable|exists:categories,id', // Must exist in categories table
        ]);

        // Create the task using Eloquent mass assignment
        Task::create($validated);

        // Redirect with a flash message (shows as a notification)
        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    // show() — Shows a single task (we'll redirect to edit instead)
    public function show(Task $task)
    {
        return redirect()->route('tasks.edit', $task);
    }

    // edit() — Shows the form to edit a task
    // Laravel automatically finds the task by ID via Route Model Binding meaning if the URL is /tasks/5/edit, it will automatically find the Task with ID 5 and pass it to this method as $task
    public function edit(Task $task)
    {
        $categories = Category::all();
        return view('tasks.edit', compact('task', 'categories'));
    }

    // update() — Saves the edited task
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:todo,in_progress,completed,submitted',
            'priority'    => 'required|in:low,medium,high',
            'due_date'    => 'nullable|date',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        // Update the task using Eloquent
        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
    }

    // destroy() — Soft deletes a task (moves to trash, not permanently deleted)
    public function destroy(Task $task)
    {
        $task->delete(); // Because we use SoftDeletes, this sets deleted_at timestamp
        return redirect()->back()->with('success', 'Task deleted!');
    }

    // updateStatus() — Quick status update via a button click
    public function updateStatus(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:todo,in_progress,completed,submitted',
        ]);

        $task->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status updated!');
    }
}
