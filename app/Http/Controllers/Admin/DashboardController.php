<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Project;
use DB;

class DashboardController extends Controller
{
    public function index()
    {
        $title = 'Dashboard';

        $monthlyInvoices = DB::table('invoices')
            ->select(
                DB::raw("DATE_FORMAT(invoice_date, '%M %Y') as invoice_month"),
                DB::raw("COUNT(id) as invoice_count"),
                DB::raw("SUM(total_amount) as monthly_total")
            )
            // ->when($clientId, fn ($q) => $q->where('client_id', $clientId))
            // ->when($status, fn ($q) => $q->where('status', $status))
            ->groupBy(DB::raw("DATE_FORMAT(invoice_date, '%M %Y')"))
            ->orderBy('invoice_month', 'desc')
            ->get();

        $allClient = Client::all();
        $allProject = Project::all();
        $clientCount = Client::count();
        $projectCount = Project::count(); // Placeholder for project count
        return view('admin.dashboard', compact('title', 'clientCount', 'projectCount', 'monthlyInvoices', 'allClient','allProject'));
    }
}
