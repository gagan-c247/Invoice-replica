<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\InvoiceRequest;
use App\Models\ActivityLog;
use App\Models\Bank;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Mpdf\Mpdf;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        if ($request->expectsJson()) {
            $allInvoices = Invoice::query()->with('approve:id,name');

            // Tabs: past vs future
            $tab = $request->string('tab', 'past')->toString();
            $today = Carbon::today();
            if ($tab === 'future') {
                $allInvoices->whereDate('invoice_date', '>', $today);
            } else {
                // default: past (includes today)
                $allInvoices->whereDate('invoice_date', '<=', $today);
            }

            // Optional legacy search (UI search box removed, but keep API compatible)
            if ($request->filled('search')) {
                $search = $request->string('search')->toString();
                $allInvoices->where(function ($query) use ($search) {
                    $query->where('invoice_number', 'like', "%{$search}%")
                        ->orWhere('invoice_title', 'like', "%{$search}%")
                        ->orWhereRaw("JSON_EXTRACT(client_snapshot, '$.organization_name') LIKE ?", ["%{$search}%"])
                        ->orWhereRaw("JSON_EXTRACT(client_snapshot, '$.name') LIKE ?", ["%{$search}%"])
                        ->orWhereRaw("JSON_EXTRACT(project_snapshot, '$.project_name') LIKE ?", ["%{$search}%"]);
                });
            }

            // Filters: project_name + client_name
            // Preferred filters (dropdown): exact match by IDs
            if ($request->filled('project_id')) {
                $allInvoices->where('project_id', $request->integer('project_id'));
            }

            if ($request->filled('client_id')) {
                $allInvoices->where('client_id', $request->integer('client_id'));
            }

            // Optional text filters (kept for compatibility)
            if ($request->filled('project_name')) {
                $projectName = $request->string('project_name')->toString();
                $allInvoices->whereRaw("JSON_EXTRACT(project_snapshot, '$.project_name') LIKE ?", ["%{$projectName}%"]);
            }

            if ($request->filled('client_name')) {
                $clientName = $request->string('client_name')->toString();
                $allInvoices->where(function ($q) use ($clientName) {
                    $q->whereRaw("JSON_EXTRACT(client_snapshot, '$.organization_name') LIKE ?", ["%{$clientName}%"])
                      ->orWhereRaw("JSON_EXTRACT(client_snapshot, '$.name') LIKE ?", ["%{$clientName}%"]);
                });
            }

            if ($request->filled('filter_month')) {
                $allInvoices->whereMonth('invoice_date', $request->integer('filter_month'));
            }

            if ($request->filled('filter_year')) {
                $allInvoices->whereYear('invoice_date', $request->integer('filter_year'));
            }

            $perPage = min(max((int) $request->input('per_page', 40), 1), 500);
            // Tab-aware ordering:
            // - past: show latest invoices first
            // - future: show earliest upcoming invoices first
            $orderDirection = ($tab === 'future') ? 'asc' : 'desc';
            $allInvoices = $allInvoices
                ->orderBy('invoice_date', $orderDirection)
                ->orderBy('created_at', $orderDirection)
                ->paginate($perPage);
            return response()->json(['data' => $allInvoices], status: 200);
        }

        // Build filter dropdown data with invoice counts.
        // Only include projects/clients that actually have invoices (hide 0 counts).
        $projectCounts = Invoice::query()
            ->select('project_id', DB::raw('COUNT(*) as invoices_count'))
            ->whereNotNull('project_id')
            ->groupBy('project_id')
            ->pluck('invoices_count', 'project_id');

        $projects = Project::query()
            ->select(['id', 'project_name'])
            ->whereIn('id', $projectCounts->keys())
            ->orderBy('project_name')
            ->get()
            ->each(function ($p) use ($projectCounts) {
                $p->invoices_count = (int) ($projectCounts[$p->id] ?? 0);
            });

        $clientCounts = Invoice::query()
            ->select('client_id', DB::raw('COUNT(*) as invoices_count'))
            ->whereNotNull('client_id')
            ->groupBy('client_id')
            ->pluck('invoices_count', 'client_id');

        $clients = Client::query()
            ->select(['id', 'organization_name', 'name'])
            ->whereIn('id', $clientCounts->keys())
            ->orderBy('organization_name')
            ->orderBy('name')
            ->get()
            ->each(function ($c) use ($clientCounts) {
                $c->invoices_count = (int) ($clientCounts[$c->id] ?? 0);
            });

        return view('admin.invoice.index', compact('projects', 'clients'));
    }

    // public function create()
    // {
    //     $allClient = Client::get();
    //     $allProject = Project::where('status', 'inactive')->get();
    //     $allBank = Bank::orderByDesc('id')->get();
    //     return view('admin.invoice.create',compact('allClient','allProject','allBank'))->render();
    // }

    /**
     * Show a single invoice.
     *
     * Currently we don't have a dedicated \"show\" page, so
     * redirect to the PDF download for this invoice.
     */
    public function show(Invoice $invoice)
    {
        return redirect()->route('invoices.pdf', $invoice->id);
    }

    public function edit($id)
    {
        $invoice = Invoice::where('invoice_number',$id)->firstOrFail();
        $allProject = Project::with('client')->orderBy('project_name', 'asc')->get();
        $allClients = Client::all()->keyBy('id');
        $bank = Bank::orderByDesc('id')->first();

        // Company info (same as PDF)
        $logoPath = public_path('admin/images/logo/Chapter247LOGO.png');
        $logoSrc = File::exists($logoPath) ? asset('admin/images/logo/Chapter247LOGO.png') : null;

        $company = [
            'name' => 'Chapter247 Infotech',
            'address' => 'Apollo Gold Plaza',
            'city_state_country' => 'Indore, India',
            'email' => 'finance@chapter247.com',
            'logo' => $logoSrc,
            'url' => 'www.chapter247.com',
            'gst_number' => 'U72900MP2015PTC034777'
        ];

        // Bank information (SAC code from bank; default 998314 if not set)
        $defaultSacCode = '998314';
        $bankInformation = $bank ? [
            'bank_name'               => $bank->bank_name ?? '',
            'bank_address'            => $bank->bank_address ?? '',
            'account_holder'          => $bank->account_holder_name ?? '',
            'account_holder_address'  => $bank->account_holder_address ?? '',
            'account_number'          => $bank->account_number ?? '',
            'ifsc_code'               => $bank->ifsc_code ?? '',
            'swift_code'              => $bank->swift_code ?? '',
            'sac_code'                => $bank->sac_code ?? $defaultSacCode,
        ] : ['sac_code' => $defaultSacCode];

        // Generate preview invoice number
        $previewInvoiceNumber = $invoice->invoice_number;
        // Default email content template (placeholders: [Client Name], [Company Name])
        $defaultEmailContent = "Dear [Client Name],<br> I hope, you are doing well. <br>Please find the attached invoice for the services provided by [Company Name]. All invoice details are included in the attached document.<br>Kindly review and process the payment as per the invoice. Please feel free to reach out if any clarification is required.<br><br>Thank you for your continued partnership.<br>Best regards,<br> <b>[Company Name]</b>";
        $defaultEmailContent = str_replace('[Company Name]', $company['name'], $defaultEmailContent);

        return view('admin.invoice.create-form', compact(
            'allProject',
            'allClients',
            'company',
            'bankInformation',
            'previewInvoiceNumber',
            'defaultEmailContent',
            'invoice'
        ));
    }

    public function update(InvoiceRequest $request, $id)
    {
        $invoice = Invoice::findOrFail($id);
        $data = $request->validated();

        $data["invoice_items"] = collect($data['invoice_items'])->values()->toArray();

        // If this invoice is recurring/locked, only allow changing amounts.
        if (($invoice->invoice_type ?? null) === 'recurring' || (bool) ($invoice->is_recurring ?? false) === true) {
            $data = $this->applyRecurringAmountOnlyUpdate($invoice, $data);
            $invoice->update($data);

            if ($request->input('save_action') === 'save_and_preview') {
                return redirect()->route('invoices.created-preview', ['invoice_number' => $invoice->invoice_number]);
            }

            return redirect()->route('invoices.edit', $invoice->invoice_number)
                ->with('success', __('invoice.update_success', ['attribute' => 'Invoice']));
        }

        // invoice_number and ref_token must be placed at the front of $data so that
        // Eloquent's fill() sets them in $attributes before processing any encrypted field.
        $newInvoiceNumber = Invoice::generateInvoiceNumber($data['invoice_date'] ?? now());
        $data = [
            'invoice_number' => $newInvoiceNumber,
            'ref_token'      => app(\App\Services\InvoiceEncryptionService::class)->encryptRef($newInvoiceNumber),
        ] + $data;

        $data['bank_snapshot'] = $bank = Bank::orderByDesc('id')->first();
        $data['bank_account_id'] = $bank->id;
        $data['project_snapshot'] = $project =Project::find($data['project_id']);
        $data['client_snapshot'] = Client::find($project->client_id);
        $data['client_id'] = $project->client_id;

        // Generate invoice title: "Invoice " + month name + year
        $invoiceDate = isset($data['invoice_date']) ? Carbon::parse($data['invoice_date']) : now();
        $monthName = $invoiceDate->format('F'); // Full month name like "February"
        $year = $invoiceDate->format('Y'); // Full year like "2026"
        $data['invoice_title'] = $request->invoice_title  ?: (' Invoice ' . $monthName . ' ' . $year);

        $recurringData = $this->recurringLogic($request);
        $data['recurrence']  = $recurringData['recurrence'];
        $data['next_recurring_date'] = $recurringData['billable_date'];

        // if ($data['status'] == 'approved') {
        //     $data['approved_at'] = now();
        //     $data['approved_by'] = auth()->id();
        // }
        $invoice->update($data);

        if ($request->input('save_action') === 'save_and_preview') {
            return redirect()->route('invoices.created-preview', ['invoice_number' => $invoice->invoice_number]);
        }
        return redirect()->route('invoices.edit', $invoice->invoice_number)
            ->with('success', __('invoice.update_success', ['attribute' => 'Invoice']));
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return response()->json([
                    'message' => 'Invoice deleted successfully'
                ]);
    }

    /**
     * Tab-aware filter options for listing UI (Projects + Clients with counts).
     */
    public function filterOptions(Request $request)
    {
        $tab = $request->string('tab', 'past')->toString();
        $today = Carbon::today();

        $base = Invoice::query();
        if ($tab === 'future') {
            $base->whereDate('invoice_date', '>', $today);
        } else {
            $base->whereDate('invoice_date', '<=', $today);
        }

        $projectCounts = (clone $base)
            ->select('project_id', DB::raw('COUNT(*) as invoices_count'))
            ->whereNotNull('project_id')
            ->groupBy('project_id')
            ->pluck('invoices_count', 'project_id');

        $projects = Project::query()
            ->select(['id', 'project_name'])
            ->whereIn('id', $projectCounts->keys())
            ->orderBy('project_name')
            ->get()
            ->map(function ($p) use ($projectCounts) {
                $count = (int) ($projectCounts[$p->id] ?? 0);
                return [
                    'id' => $p->id,
                    'text' => "{$p->project_name} ({$count})",
                ];
            })
            ->values();

        $clientCounts = (clone $base)
            ->select('client_id', DB::raw('COUNT(*) as invoices_count'))
            ->whereNotNull('client_id')
            ->groupBy('client_id')
            ->pluck('invoices_count', 'client_id');

        $clients = Client::query()
            ->select(['id', 'organization_name', 'name'])
            ->whereIn('id', $clientCounts->keys())
            ->orderBy('organization_name')
            ->orderBy('name')
            ->get()
            ->map(function ($c) use ($clientCounts) {
                $name = $c->organization_name ?: $c->name;
                $count = (int) ($clientCounts[$c->id] ?? 0);
                return [
                    'id' => $c->id,
                    'text' => "{$name} ({$count})",
                ];
            })
            ->values();

        return response()->json([
            'projects' => $projects,
            'clients' => $clients,
        ], 200);
    }

    /**
     * Bulk delete invoices (optionally delete full recurring series).
     *
     * - Efficient: uses a single delete query.
     * - Safe defaults: when delete_series=false, deletes only selected invoices.
     * - When delete_series=true, expands recurring selections to full series.
     */
    public function destroyBulk(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!is_array($ids)) $ids = [];
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), fn ($v) => $v > 0)));

        if (count($ids) === 0) {
            return response()->json(['message' => 'No invoices selected'], 422);
        }

        $deleteSeries = (bool) $request->boolean('delete_series', false);

        // Fetch minimal data in one query (avoid N+1)
        $invoices = Invoice::query()
            ->whereIn('id', $ids)
            ->get(['id', 'invoice_number', 'invoice_type', 'recurrence']);

        if ($invoices->isEmpty()) {
            return response()->json(['message' => 'No matching invoices found'], 404);
        }

        $seriesIds = [];
        if ($deleteSeries) {
            foreach ($invoices as $inv) {
                $sid = $this->getRecurringSeriesId($inv);
                if (!empty($sid)) $seriesIds[] = (int) $sid;
            }
            $seriesIds = array_values(array_unique(array_filter($seriesIds, fn ($v) => $v > 0)));
        }

        $deleted = 0;
        $expanded = 0;

        DB::transaction(function () use ($ids, $seriesIds, &$deleted, &$expanded, $deleteSeries) {
            if ($deleteSeries && count($seriesIds) > 0) {
                // Determine how many additional rows will be removed (for messaging)
                $expanded = (int) Invoice::query()
                    ->whereIn('id', $seriesIds)
                    ->orWhereIn('recurrence->parent_invoice_id', $seriesIds)
                    ->count();

                $deleted = (int) Invoice::query()
                    ->whereIn('id', $ids)
                    ->orWhereIn('id', $seriesIds)
                    ->orWhereIn('recurrence->parent_invoice_id', $seriesIds)
                    ->delete();
            } else {
                $deleted = (int) Invoice::query()
                    ->whereIn('id', $ids)
                    ->delete();
            }
        });

        // Audit log (bulk operation) – bulk delete query bypasses Eloquent delete events.
        try {
            $user = \Illuminate\Support\Facades\Auth::user();
            ActivityLog::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'module' => 'invoice',
                'action' => 'bulk_deleted',
                'reference_id' => null,
                'description' => 'Invoices bulk deleted (' .
                    'selected=' . count($ids) .
                    ', delete_series=' . ($deleteSeries ? '1' : '0') .
                    ', series_ids=' . implode(',', $seriesIds) .
                    ', deleted=' . $deleted .
                    ') by ' . ($user->email ?? 'unknown'),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Failed to write bulk invoice delete activity log', [
                'selected_ids' => $ids,
                'series_ids' => $seriesIds,
                'error' => $e->getMessage(),
            ]);
        }

        $message = $deleted === 1 ? 'Invoice deleted successfully' : "Deleted {$deleted} invoices successfully";
        if ($deleteSeries && count($seriesIds) > 0 && $expanded > 0) {
            $message = "Deleted {$deleted} invoices successfully (recurring series expanded)";
        }

        return response()->json([
            'message' => $message,
            'deleted' => $deleted,
        ], 200);
    }

    /**
     * Recurring series info (used by UI before delete).
     *
     * Series identifier is inferred from recurrence JSON:
     * - If invoice has recurrence.parent_invoice_id => that is the series root.
     * - Else if this invoice itself is a recurring template => its own id is the root.
     * - Otherwise => not part of a series.
     */
    public function recurringSeriesInfo(Invoice $invoice)
    {
        $seriesId = $this->getRecurringSeriesId($invoice);
        if (empty($seriesId)) {
            return response()->json([
                'is_recurring_series' => false,
                'series_id' => null,
                'count' => 1,
            ], 200);
        }

        $count = (int) $this->recurringSeriesQuery($seriesId)->count();

        return response()->json([
            'is_recurring_series' => $count > 1,
            'series_id' => $seriesId,
            'count' => $count,
        ], 200);
    }

    /**
     * Bulk delete all invoices in the same recurring series.
     *
     * Uses a single delete query for performance; because this bypasses Eloquent model
     * events, we create a single ActivityLog entry describing the bulk operation.
     */
    public function destroyRecurringSeries(Invoice $invoice)
    {
        $seriesId = $this->getRecurringSeriesId($invoice);
        if (empty($seriesId)) {
            // Fallback: treat as normal delete
            $invoice->delete();
            return response()->json(['message' => 'Invoice deleted successfully'], 200);
        }

        $query = $this->recurringSeriesQuery($seriesId);
        $count = (int) $query->count();

        // Edge case: only one invoice in series -> delete normally (keeps existing behavior + observers)
        if ($count <= 1) {
            $invoice->delete();
            return response()->json(['message' => 'Invoice deleted successfully'], 200);
        }

        // Perform bulk delete
        $deleted = (int) $query->delete();

        // Audit log (bulk operation)
        try {
            $user = \Illuminate\Support\Facades\Auth::user();
            ActivityLog::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'module' => 'invoice',
                'action' => 'bulk_deleted',
                'reference_id' => $seriesId,
                'description' => "Recurring invoice series deleted (series_id={$seriesId}, invoices_deleted={$deleted}) by " . ($user->email ?? 'unknown'),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Throwable $e) {
            // Avoid breaking delete if logging fails
            \Illuminate\Support\Facades\Log::warning('Failed to write bulk invoice delete activity log', [
                'series_id' => $seriesId,
                'error' => $e->getMessage(),
            ]);
        }

        return response()->json([
            'message' => "Deleted {$deleted} related invoices successfully",
            'deleted' => $deleted,
        ], 200);
    }

    /**
     * Full-page invoice PDF preview inside the admin UI (embedded browser PDF viewer via iframe).
     */
    public function createdPreview(string $invoice_number)
    {
        $invoice = Invoice::where('invoice_number', $invoice_number)->firstOrFail();

        return view('admin.invoice.created-preview', compact('invoice'));
    }

    public function downloadInvoice(Request $request,$id)
    {
        $invoice = Invoice::where('invoice_number',$id)->first();

        // Company info + logo (local file path for mPDF)
        $logoPath = public_path('admin/images/logo/Chapter247LOGO.png');
        $logoSrc = File::exists($logoPath)
            ? ('file:///' . str_replace('\\', '/', $logoPath))
            : null;

        $company = [
            'name' => 'Chapter247 Infotech',
            'address' => 'Apollo Gold Plaza',
            "city_state_country" => 'Indore, India',
            'email' => 'finance@chapter247.com',
            'logo' => $request->input('preview') === '1' ? asset('admin/images/logo/Chapter247LOGO.png') : $logoSrc,
            'url' => 'www.chapter247.com',
            'gst_number' => 'U72900MP2015PTC034777'
        ];

        // Client snapshot: we now use a single `address` column on clients.
        $snapshot = $invoice->client_snapshot ?? [];
        $client = [
            'name'    => $snapshot['name']    ?? '',
            'address' => $snapshot['address'] ?? '',
            'email'   => $snapshot['email']   ?? '',
            'phone'   => $snapshot['phone']   ?? '',
        ];

        // Bank snapshot – guard missing keys; include all fields for PDF.
        $bankSnapshot = $invoice->bank_snapshot ?? [];
        $bankInformation = [
            'bank_name'               => $bankSnapshot['bank_name']               ?? '',
            'bank_address'            => $bankSnapshot['bank_address']           ?? '',
            'account_holder'          => $bankSnapshot['account_holder_name']     ?? '',
            'account_holder_name'     => $bankSnapshot['account_holder_name']     ?? '',
            'account_holder_address' => $bankSnapshot['account_holder_address']  ?? '',
            'account_number'          => $bankSnapshot['account_number']          ?? '',
            'ifsc_code'               => $bankSnapshot['ifsc_code']               ?? '',
            'swift_code'              => $bankSnapshot['swift_code']              ?? '',
        ];

        if ($request->has('preview') && $request->input('preview') === '1') {
            // For preview, we can return the rendered HTML directly
            return view('admin.invoice.pdf.template-preview', compact(
                'invoice',
                'company',
                'client',
                'bankInformation'
            ));
        }

        $html = view('admin.invoice.pdf.template', compact(
            'invoice',
            'company',
            'client',
            'bankInformation'
        ))->render();
        // return $html;

        // return view('admin.invoice.pdf.template', compact(
        //     'invoice',
        //     'company',
        //     'client',
        //     'bankInformation'
        // ));
        // Ensure mPDF temp directory exists
        $tempDir = storage_path('mpdf');
        if (! File::isDirectory($tempDir)) {
            File::makeDirectory($tempDir, 0775, true);
        }

        $mpdf = new Mpdf(['tempDir' => $tempDir]);
        $mpdf->WriteHTML($html);

        $user = \Illuminate\Support\Facades\Auth::user();

        if (! $request->boolean('embedded')) {
            ActivityLog::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'module' => 'invoice',
                'action' => 'pdf_generated',
                'reference_id' => $invoice->id,
                'description' => 'Invoice PDF Download: '.$invoice->invoice_number.' by '.$user->email,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }

        return $mpdf->Output($invoice->invoice_number.'-'.date('Ymdhis').'.pdf', 'I');

    }


    public function updateStatus($id)
    {
        // 1. Get client from database
        $invoice = Invoice::findOrFail($id);

        // 2. Get current status
        $currentStatus = $invoice->status;

        // 3. Update status (example: toggle)
        $invoice->status = 'paid';
        $invoice->next_recurring_date = now()->copy()->addMonth();

        // 4. Save changes
        $invoice->save();

        return response()->json([
            'success' => true,
            'message' => 'Invoice status updated successfully',
            'old_status' => $currentStatus,
            'new_status' => $invoice->status
        ]);
    }

    /**
     * Display the invoice creation form that looks like the PDF
     */
    public function createForm(Request $request)
    {
        $allProject = Project::where('status', 'active')
            ->with('client')
            ->orderBy('project_name', 'asc')
            ->get();
        $allClients = Client::all()->keyBy('id');
        $bank = Bank::orderByDesc('id')->first();

        // Company info (same as PDF)
        $logoPath = public_path('admin/images/logo/Chapter247LOGO.png');
        $logoSrc = File::exists($logoPath) ? asset('admin/images/logo/Chapter247LOGO.png') : null;

        $company = [
            'name' => 'Chapter247 Infotech',
            'address' => 'Apollo Gold Plaza',
            'city_state_country' => 'Indore, India',
            'email' => 'finance@chapter247.com',
            'logo' => $logoSrc,
            'url' => 'www.chapter247.com',
            'gst_number' => 'U72900MP2015PTC034777'
        ];

        // Bank information (SAC code from bank; default 998314 if not set)
        $defaultSacCode = '998314';
        $bankInformation = $bank ? [
            'bank_name'               => $bank->bank_name ?? '',
            'bank_address'            => $bank->bank_address ?? '',
            'account_holder'          => $bank->account_holder_name ?? '',
            'account_holder_address'  => $bank->account_holder_address ?? '',
            'account_number'          => $bank->account_number ?? '',
            'ifsc_code'               => $bank->ifsc_code ?? '',
            'swift_code'              => $bank->swift_code ?? '',
            'sac_code'                => $bank->sac_code ?? $defaultSacCode,
        ] : ['sac_code' => $defaultSacCode];

        // Generate preview invoice number
        $previewInvoiceNumber = null;


        // Default email content template (placeholders: [Client Name], [Company Name])
        $defaultEmailContent = "Dear [Client Name],<br> I hope, you are doing well. <br>Please find the attached invoice for the services provided by [Company Name]. All invoice details are included in the attached document.<br>Kindly review and process the payment as per the invoice. Please feel free to reach out if any clarification is required.<br><br>Thank you for your continued partnership.<br>Best regards,<br> <b>[Company Name]</b>";
        $defaultEmailContent = str_replace('[Company Name]', $company['name'], $defaultEmailContent);

        if ($request->has("old")) {
            return view('admin.invoice.create-form-old', compact(
                'allProject',
                'allClients',
                'company',
                'bankInformation',
                'previewInvoiceNumber',
                'defaultEmailContent'
            ));
        }

        return view('admin.invoice.create-form', compact(
                'allProject',
                'allClients',
                'company',
                'bankInformation',
                'previewInvoiceNumber',
                'defaultEmailContent'
            ));
    }

    /**
     * Preview invoice number for a selected invoice date (AJAX helper).
     */
    public function previewNumber(Request $request)
    {
        $date = $request->string('date')->toString();
        if (empty($date)) {
            return response()->json(['status' => false, 'message' => 'Missing date'], 422);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'invoice_number' => Invoice::generateInvoiceNumber($date),
            ],
        ], 200);
    }

    /**
     * Store the invoice from the PDF-style form
     *
     * InvoiceRequest
     *
     */
    public function storeForm(InvoiceRequest $request)
    {
        // return $request->all();
        $data = $request->validated();
        $data["invoice_items"] = collect($data['invoice_items'])->values()->toArray();

        // invoice_number must be resolved before any encrypted field is processed by
        // EncryptedCast::set(), so generate it first and place it at the front of $data.
        $invoiceNumber = Invoice::generateInvoiceNumber($data['invoice_date'] ?? now());
        $data = ['invoice_number' => $invoiceNumber] + $data;

        $data['bank_snapshot'] = $bank = Bank::orderByDesc('id')->first();
        $data['bank_account_id'] = $bank->id;
        $data['project_snapshot'] = $project = Project::find($data['project_id']);
        $data['client_snapshot'] = Client::find($project->client_id);
        $data['client_id'] = $project->client_id;

        $recurringData = $this->recurringLogic($request);
        $data['recurrence']  = $recurringData['recurrence'];
        $data['next_recurring_date'] = $recurringData['billable_date'];
        $data['is_recurring'] = ($request->string('invoice_type')->toString() === 'recurring');

        // SAC code from bank (settings); default 998314 if not set
        $data['sac_code'] = $bank->sac_code ?? ($data['sac_code'] ?? '998314');

        // Generate invoice title: "Invoice " + month name + year
        $invoiceDate = isset($data['invoice_date']) ? Carbon::parse($data['invoice_date']) : now();
        $monthName = $invoiceDate->format('F'); // Full month name like "February"
        $year = $invoiceDate->format('Y'); // Full year like "2026"
        $data['invoice_title'] = $request->invoice_title  ?: (' Invoice ' . $monthName . ' ' . $year);

        // Email subject: use invoice title if not provided
        $data['email_subject'] = !empty($data['email_subject']) ? $data['email_subject'] : $data['invoice_title'];

        $invoice = DB::transaction(function () use ($data, $request) {
            $invoice = Invoice::create($data);

            // If recurring invoice with interval cycle, pre-create all upcoming invoices now.
            if ($invoice && ($invoice->invoice_type ?? null) === 'recurring') {
                $cycle = (int) $request->input('interval_cycle', 0);
                if ($cycle > 0) {
                    $this->createUpcomingInvoicesFromRecurringTemplate($invoice, $cycle);

                    // Prevent cron from generating duplicates for fixed cycles.
                    // $recurrence = is_array($invoice->recurrence) ? $invoice->recurrence : (array) $invoice->recurrence;
                    // if (!empty($recurrence)) {
                    //     $recurrence['cycles_remaining'] = 4;
                    //     $invoice->recurrence = $recurrence;
                    // }
                    // $invoice->next_recurring_date = null;
                    // $invoice->save();
                }
            }

            return $invoice;
        });

        if ($invoice) {
            if ($request->input('save_action') === 'save_and_preview') {
                return redirect()->route('invoices.created-preview', ['invoice_number' => $invoice->invoice_number]);
            }

            return redirect()->route('invoices.edit', $invoice->invoice_number)
                ->with('success', __('invoice.create_success', ['attribute' => 'Invoice']));
        } else {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => __('invoice.create_failed', ['attribute' => 'Invoice'])]);
        }
    }

    private function recurringLogic(Request $request) : array {
        $recurrence = [];
        $billableDate = null;
        switch ($request->interval) {

            case 'weekly':
                $recurrence = [
                    'type' => 'weekly',
                    'week_day' => $request->week_day,
                ];

                // set next occurrence as billable_date
                $billableDate = now()->next($request->week_day)->format('Y-m-d');
                break;

            case 'monthly':
                $recurrence = [
                    'type' => 'monthly',
                    'day' => $request->monthly_date,
                ];
                $day = (int) min($request->monthly_date, now()->daysInMonth);
                $billableDate = now()->day($day)->format('Y-m-d');

                if (now()->gte($billableDate)) {
                    $day = (int) min($request->monthly_date, now()->copy()->addMonth()->daysInMonth);
                    $billableDate = now()->addMonthNoOverflow()
                        ->day($day)
                        ->format('Y-m-d');
                }

                break;

            case 'fifteen_days':
                $recurrence = [
                    'type' => 'fifteen_days',
                ];
                // Anchor the next occurrence to the current (template) invoice date.
                $baseDate = isset($request->invoice_date)
                    ? Carbon::parse($request->invoice_date)->startOfDay()
                    : now()->startOfDay();
                $billableDate = $baseDate->copy()->addDays(15)->format('Y-m-d');
                break;

            case 'yearly':
                $recurrence = [
                    'type' => 'yearly',
                    'month' => (int) $request->yearly_month,
                    'day' => (int) $request->yearly_date,
                ];

                $year = now()->year;
                $day = min($request->yearly_date, \Carbon\Carbon::create($year, $request->yearly_month)->daysInMonth);

                $billableDate = \Carbon\Carbon::create($year, $request->yearly_month, $day);

                if ($billableDate->lte(now())) {
                    $year++;
                    $day = min($request->yearly_date, \Carbon\Carbon::create($year, $request->yearly_month)->daysInMonth);
                    $billableDate = \Carbon\Carbon::create($year, $request->yearly_month, $day);
                }

                $billableDate = $billableDate->format('Y-m-d');
                break;
        }

        // Persist the selected interval in recurrence for convenience/debugging.
        if ($request->filled('interval')) {
            $recurrence['interval'] = $request->string('interval')->toString();
        }

        // Limit how many recurring invoices get generated.
        // We store this in recurrence JSON so the cron/command can decrement it.
        if ($request->string('invoice_type')->toString() === 'recurring') {
            $cycle = (int) $request->input('interval_cycle', 0);
            if ($cycle > 0) {
                $recurrence['cycles_total'] = $cycle;
                $recurrence['cycles_remaining'] = $cycle;
            }
        }
        \Illuminate\Support\Facades\Log::info('Recurring logic result', ['recurrence' => $recurrence, 'billable_date' => $billableDate]);
        return [
            'recurrence' => $recurrence,
            'billable_date' => $billableDate
        ];

    }

    private function createUpcomingInvoicesFromRecurringTemplate(Invoice $template, int $cycle): void
    {
        // cycle includes the current invoice; upcoming are cycle-1.
        $upcomingCount = max(0, $cycle - 1);
        if ($upcomingCount === 0) return;

        $recurrence = is_array($template->recurrence) ? $template->recurrence : (array) $template->recurrence;
        $interval = $template->interval;
        $cyclesTotal = (int) ($recurrence['cycles_total'] ?? $cycle);

        $baseDate = Carbon::parse($template->invoice_date)->startOfDay();
        $nextDate = $this->getNextRecurringDateFrom($baseDate, $interval, $recurrence);

        for ($i = 0; $i < $upcomingCount && $nextDate !== null; $i++) {
            $new = $template->replicate();
            $new->invoice_number = Invoice::generateInvoiceNumber($nextDate);
            $new->invoice_date = $nextDate->copy();
            $new->billable_date = $nextDate->copy();
            $new->invoice_title = ' Invoice ' . $nextDate->format('F') . ' ' . $nextDate->format('Y');

            // Upcoming invoices are normal invoices (draft), but locked because they come from a recurring setup.
            $new->invoice_type = 'recurring';
            $new->is_recurring = true;
            // Keep interval stored for reporting/filtering (even though it's a generated one-time invoice).
            $new->interval = $template->interval;
            $new->next_recurring_date = null;
            // Keep recurrence structure consistent across the app.
            $templateRecurrence = is_array($template->recurrence) ? $template->recurrence : (array) $template->recurrence;
            $newRecurrence = [
                'type' => $templateRecurrence['type'] ?? ($template->interval ?? null),
                'interval' => $templateRecurrence['interval'] ?? ($template->interval ?? null),
                'cycles_total' => (int) ($templateRecurrence['cycles_total'] ?? $cyclesTotal),
                // Dynamic remaining: for total=3 -> upcoming#1 rem=1, upcoming#2 rem=0
                'cycles_remaining' => max(0, $cyclesTotal - ($i + 1)),
                'parent_invoice_id' => $template->id, // for reference; not strictly needed
            ];

            if (!empty($templateRecurrence['day'])) {
                $newRecurrence['day'] = (string) $templateRecurrence['day'];
            }
            if (!empty($templateRecurrence['week_day'])) {
                $newRecurrence['week_day'] = $templateRecurrence['week_day'];
            }
            if (!empty($templateRecurrence['month'])) {
                $newRecurrence['month'] = (int) $templateRecurrence['month'];
            }
            $new->recurrence = $newRecurrence;
            $new->status = 'draft';
            $new->save();

            $baseDate = $nextDate->copy();
            $nextDate = $this->getNextRecurringDateFrom($baseDate, $interval, $recurrence);
        }
    }

    private function getNextRecurringDateFrom(Carbon $fromDate, ?string $interval, array $recurrence): ?Carbon
    {
        if (empty($interval)) return null;

        $from = $fromDate->copy()->startOfDay();

        if ($interval === 'weekly') {
            $day = $recurrence['week_day'] ?? null;
            if (empty($day)) return null;
            return $from->copy()->next($day)->startOfDay();
        }

        if ($interval === 'monthly') {
            $day = (int) ($recurrence['day'] ?? 0);
            if ($day <= 0) return null;

            $candidate = $from->copy()->day(min($day, $from->daysInMonth))->startOfDay();
            if ($candidate->lte($from)) {
                $nextMonth = $from->copy()->addMonthNoOverflow();
                $candidate = $nextMonth->day(min($day, $nextMonth->daysInMonth))->startOfDay();
            }
            return $candidate;
        }

        if ($interval === 'yearly') {
            $month = (int) ($recurrence['month'] ?? 0);
            $day = (int) ($recurrence['day'] ?? 0);
            if ($month <= 0 || $day <= 0) return null;

            $year = $from->year;
            $candidateDay = min($day, Carbon::create($year, $month, 1)->daysInMonth);
            $candidate = Carbon::create($year, $month, $candidateDay)->startOfDay();
            if ($candidate->lte($from)) {
                $year++;
                $candidateDay = min($day, Carbon::create($year, $month, 1)->daysInMonth);
                $candidate = Carbon::create($year, $month, $candidateDay)->startOfDay();
            }
            return $candidate;
        }

        if ($interval === 'fifteen_days') {
            return $from->copy()->addDays(15)->startOfDay();
        }

        return null;
    }

    private function applyRecurringAmountOnlyUpdate(Invoice $invoice, array $validated): array
    {
        $existingItems = is_array($invoice->invoice_items) ? $invoice->invoice_items : (array) $invoice->invoice_items;
        $incomingItems = is_array($validated['invoice_items'] ?? null) ? $validated['invoice_items'] : [];

        // Keep description exactly as-is; only update amounts by index.
        foreach ($existingItems as $idx => $item) {
            if (array_key_exists($idx, $incomingItems) && array_key_exists('amount', $incomingItems[$idx] ?? [])) {
                $existingItems[$idx]['amount'] = (float) $incomingItems[$idx]['amount'];
            }
        }

        $subtotal = 0.0;
        foreach ($existingItems as $item) {
            $subtotal += (float) ($item['amount'] ?? 0);
        }

        $discount = (float) ($invoice->discount ?? 0);
        $total = max(0, $subtotal - $discount);

        $keep = [
            'invoice_items' => $existingItems,
            'subtotal' => round($subtotal, 2),
            'total_amount' => round($total, 2),
            // Keep these fields unchanged explicitly.
            'discount' => $invoice->discount,
            'discount_note' => $invoice->discount_note,
            'note' => $invoice->note,
            'email_subject' => $invoice->email_subject,
            'email_content' => $invoice->email_content,
            'amount_in_words' => $validated['amount_in_words'] ?? $invoice->amount_in_words,
        ];

        return $keep;
    }

    private function getRecurringSeriesId(Invoice $invoice): ?int
    {
        $parentId = (int) data_get($invoice->recurrence ?? [], 'parent_invoice_id', 0);
        if ($parentId > 0) return $parentId;

        // Treat the recurring template/root itself as the series id.
        if (($invoice->invoice_type ?? null) === 'recurring') {
            return (int) $invoice->id;
        }

        return null;
    }

    private function recurringSeriesQuery(int $seriesId)
    {
        // Root invoice + all invoices whose recurrence JSON points to root.
        return Invoice::query()
            ->where('id', $seriesId)
            ->orWhere('recurrence->parent_invoice_id', $seriesId);
    }

}
