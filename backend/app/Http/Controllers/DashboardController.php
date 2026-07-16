<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //


    public function index()
    {
        $user = auth()->user();

        // Get total counts grouped by status directly from database
        $metrics = $user->tasks()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalTasks = $user->tasks()->count();

        return response()->json([
            'total_tasks' => $totalTasks,
            'pending_tasks' => $metrics['pending'] ?? 0,
            'in_progress_tasks' => $metrics['in_progress'] ?? 0,
            'completed_tasks' => $metrics['done'] ?? 0,
        ]);
    }
}
