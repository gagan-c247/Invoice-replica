<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Project;

class DashboardController extends Controller
{
    public function index()
    {
        $title = 'Dashboard';
        $clientCount = Client::count();
        $projectCount = Project::count(); // Placeholder for project count
        return view('admin.dashboard', compact('title', 'clientCount', 'projectCount'));
    }
}
