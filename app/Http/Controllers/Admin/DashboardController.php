<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Project;
use Illuminate\Http\Request;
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
            ->orderBy('invoice_month', 'asc')
            ->get();

        $allClient = Client::all();
        $allProject = Project::all();
        $clientCount = Client::count();
        $projectCount = Project::count(); // Placeholder for project count
        $invoiceCount = Invoice::count();
        return view('admin.dashboard', compact('title', 'clientCount', 'projectCount', 'monthlyInvoices', 'allClient','allProject', 'invoiceCount'));
    }

    public function filter(Request $request)
    {
        $query = Invoice::query();

        if (!empty($request->client)) {
            $query->where('client_id', $request->client);
        }

        if (!empty($request->project)) {
            $query->where('project_id', $request->project);
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        // Monthly grouping
        $monthlyInvoices = $query
            ->select(
                DB::raw("DATE_FORMAT(invoice_date, '%M %Y') as invoice_month"),
                DB::raw("COUNT(*) as invoice_count"),
                DB::raw("SUM(total_amount) as monthly_total")
            )
            ->groupBy('invoice_month')
            ->orderBy('invoice_month', 'asc')
            ->get();

        // $monthlyInvoices = collect($monthlyInvoices)->sortBy('invoice_month');

        // Return partial view
        $html = view('admin.dashboard.invoice-filter', compact('monthlyInvoices'))->render();

        return response()->json([
            'html' => $html
        ]);
    }

}
