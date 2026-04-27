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
use Illuminate\Support\Facades\File;
use Mpdf\Mpdf;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        if ($request->expectsJson()) {
            $allInvoices = Invoice::query()->with('approve:id,name');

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
            $allInvoices = $allInvoices->orderBy('invoice_date', 'desc')->paginate($perPage);
            return response()->json(['data' => $allInvoices], status: 200);
        }

        $projects = Project::query()
            ->select(['id', 'project_name'])
            ->orderBy('project_name')
            ->get();

        $clients = Client::query()
            ->select(['id', 'organization_name', 'name'])
            ->orderBy('organization_name')
            ->orderBy('name')
            ->get();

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
        $allProject = Project::with('client')->get();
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
        $data = $request->validated();

        $data['bank_snapshot'] = $bank = Bank::orderByDesc('id')->first();
        $data['bank_account_id'] = $bank->id;
        $data['project_snapshot'] = $project =Project::find($data['project_id']);
        $data['client_snapshot'] = Client::find($project->client_id);
        $data['client_id'] = $project->client_id;



        // Generate invoice title: short_code + " Invoice " + month name + year
        $invoiceDate = isset($data['invoice_date']) ? Carbon::parse($data['invoice_date']) : now();
        $monthName = $invoiceDate->format('F'); // Full month name like "February"
        $year = $invoiceDate->format('Y'); // Full year like "2026"
        $data['invoice_title'] = $request->invoice_title  ?: (' Invoice ' . $monthName . ' ' . $year);

        $data['invoice_number'] = Invoice::generateInvoiceNumber($data['invoice_date'] ?? now());

        $recurringData = $this->recurringLogic($request);
        $data['recurrence']  = $recurringData['recurrence'];
        $data['next_recurring_date'] = $recurringData['billable_date'];

        $invoice = Invoice::findOrFail($id);

        // if ($data['status'] == 'approved') {
        //     $data['approved_at'] = now();
        //     $data['approved_by'] = auth()->id();
        // }
        $invoice->update($data);

        if (isset($request['save_and_preview']) && $request['save_and_preview'] == 'save_and_preview') {
            return redirect()->route('invoices.pdf', ['id' => $invoice->invoice_number, 'preview' => true])
                ->with('success', __('invoice.update_success', ['attribute' => 'Invoice']));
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

        $user = auth()->user();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'module' => 'invoice',
            'action' => 'pdf_generated',
            'reference_id' => $invoice->id,
            'description' => 'Invoice PDF Download: '.$invoice->invoice_number.' by '.$user->email,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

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
        $allProject = Project::where('status', 'active')->with('client')->get();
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
        $previewInvoiceNumber = Invoice::generateInvoiceNumber();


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
     * Store the invoice from the PDF-style form
     *
     * InvoiceRequest
     *
     */
    public function storeForm(InvoiceRequest $request)
    {
        // return $request->all();
        $data = $request->validated();
        $data['bank_snapshot'] = $bank = Bank::orderByDesc('id')->first();
        $data['bank_account_id'] = $bank->id;
        $data['project_snapshot'] = $project = Project::find($data['project_id']);
        $data['client_snapshot'] = Client::find($project->client_id);
        $data['client_id'] = $project->client_id;
        $data['invoice_number'] = Invoice::generateInvoiceNumber($data['invoice_date'] ?? now());

        $recurringData = $this->recurringLogic($request);
        $data['recurrence']  = $recurringData['recurrence'];
        $data['next_recurring_date'] = $recurringData['billable_date'];

        // SAC code from bank (settings); default 998314 if not set
        $data['sac_code'] = $bank->sac_code ?? ($data['sac_code'] ?? '998314');

        // Generate invoice title: short_code + " Invoice " + month name + year
        $invoiceDate = isset($data['invoice_date']) ? Carbon::parse($data['invoice_date']) : now();
        $monthName = $invoiceDate->format('F'); // Full month name like "February"
        $year = $invoiceDate->format('Y'); // Full year like "2026"
        $data['invoice_title'] = $request->invoice_title  ?: (' Invoice ' . $monthName . ' ' . $year);

        // Email subject: use invoice title if not provided
        $data['email_subject'] = !empty($data['email_subject']) ? $data['email_subject'] : $data['invoice_title'];

        $invoice = Invoice::create($data);

        if ($invoice) {
            if (isset($request['save_and_preview']) && $request['save_and_preview'] == 'save_and_preview') {
            return redirect()->route('invoices.pdf', ['id' => $invoice->invoice_number, 'preview' => true])
                    ->with('success', __('invoice.update_success', ['attribute' => 'Invoice']));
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
        return [
            'recurrence' => $recurrence,
            'billable_date' => $billableDate
        ];

    }

}
