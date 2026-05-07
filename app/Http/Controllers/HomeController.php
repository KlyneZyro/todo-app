<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;

class HomeController extends Controller // This controller handles the home page/dashboard
{
    // index() is called when someone visits the home page
    public function index()
    {
        // Count tasks grouped by status using Eloquent
        $stats = [
            'total'       => Task::count(),                              // All tasks
            'todo'        => Task::where('status', 'todo')->count(),      // Only todo
            'in_progress' => Task::where('status', 'in_progress')->count(), // In progress
            'completed'   => Task::where('status', 'completed')->count(), // Completed
            'submitted'   => Task::where('status', 'submitted')->count(), // Submitted
            'overdue'     => Task::whereDate('due_date', '<', today())   // Overdue tasks
                                  ->whereNotIn('status', ['completed', 'submitted'])
                                  ->count(),
        ];

        // Get the 5 most recent tasks for the dashboard preview
        // with('category') = Eager Loading — loads the related category in 1 query
        $recentTasks = Task::with('category')
                            ->latest()  // Order by created_at DESC
                            ->take(5)
                            ->get();

        // Pass data to the view using compact()
        return view('home', compact('stats', 'recentTasks'));
    }
}
