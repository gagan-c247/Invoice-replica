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
            if($request->has('search')) {
                $search = $request->input('search');
                $allInvoices->where(function($query) use ($search) {
                    $query->where('invoice_number', 'like', "%{$search}%")
                          ->orWhere('invoice_title', 'like', "%{$search}%")
                          ->orWhereRaw("JSON_EXTRACT(client_snapshot, '$.name') LIKE ?", ["%{$search}%"]);
                });
            }
            $allInvoices = $allInvoices->orderBy('invoice_number','desc')->paginate(50);
            return response()->json(['data' => $allInvoices], status: 200);
        }
        return view('admin.invoice.index');
    }

    public function create()
    {
        $allClient = Client::get();
        $allProject = Project::get();
        $allBank = Bank::orderByDesc('id')->get();
        return view('admin.invoice.create',compact('allClient','allProject','allBank'))->render();
    }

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

    public function store(InvoiceRequest $request)
    {

        $data = $request->validated();
        $data['bank_snapshot'] = $bank = Bank::orderByDesc('id')->first();
        $data['bank_account_id'] = $bank->id;
        $data['project_snapshot'] = $project =Project::find($data['project_id']);
        $data['client_snapshot'] = Client::find($project->client_id);
        $data['client_id'] = $project->client_id;
        $data['invoice_number'] = Invoice::generateInvoiceNumber();

        // Generate invoice title: short_code + " Invoice " + month name + year
        $invoiceDate = isset($data['invoice_date']) ? Carbon::parse($data['invoice_date']) : now();
        $monthName = $invoiceDate->format('F'); // Full month name like "February"
        $year = $invoiceDate->format('Y'); // Full year like "2026"
        $data['invoice_title'] = $project->short_code . ' Invoice ' . $monthName . ' ' . $year;

        $invoice =Invoice::create($data);

      if ($invoice) {
            return response()->json([
                'success' => true,
                'message' => __('invoice.create_success', ['attribute' => 'Invoice']),
                'data' => $invoice
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => __('invoice.create_failed', ['attribute' => 'Invoice'])
            ], 422);
        }
    }

    public function edit(Invoice $invoice)
    {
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
            'email' => 'info@chapter247.com',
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
        $data['invoice_title'] = $project->short_code . ' Invoice ' . $monthName . ' ' . $year;

        $invoice = Invoice::findOrFail($id);

        if ($data['status'] == 'approved') {
            $data['approved_at'] = now();
            $data['approved_by'] = auth()->id();
        }

        $invoice->update($data);

        return redirect()->back()
            ->with('success', __('invoice.update_success', ['attribute' => 'Invoice']));
        // if ($invoice) {
        //     return response()->json([
        //         'success' => true,
        //         'message' => __('invoice.update_success', ['attribute' => 'Invoice']),
        //         'data' => $invoice
        //     ]);
        // } else {
        //     return response()->json([
        //         'success' => false,
        //         'message' => __('invoice.update_failed', ['attribute' => 'Invoice'])
        //     ], 422);
        // }
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return response()->json([
                    'message' => 'Invoice deleted successfully'
                ]);
    }

    public function downloadInvoice($id)
    {
        $invoice = Invoice::findOrFail($id);

        // Company info + logo (local file path for mPDF)
        $logoPath = public_path('admin/images/logo/Chapter247LOGO.png');
        $logoSrc = File::exists($logoPath)
            ? ('file:///' . str_replace('\\', '/', $logoPath))
            : null;

        $company = [
            'name' => 'Chapter247 Infotech',
            'address' => 'Apollo Gold Plaza',
            "city_state_country" => 'Indore, India',
            'email' => 'info@chapter247.com',
            'logo' => $logoSrc,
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

        $html = view('admin.invoice.pdf.template', compact(
            'invoice',
            'company',
            'client',
            'bankInformation'
        ))->render();
        // return $html;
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
    public function createForm()
    {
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
            'email' => 'info@chapter247.com',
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
     */
    public function storeForm(InvoiceRequest $request)
    {
        $data = $request->validated();
        $data['bank_snapshot'] = $bank = Bank::orderByDesc('id')->first();
        $data['bank_account_id'] = $bank->id;
        $data['project_snapshot'] = $project = Project::find($data['project_id']);
        $data['client_snapshot'] = Client::find($project->client_id);
        $data['client_id'] = $project->client_id;
        $data['invoice_number'] = Invoice::generateInvoiceNumber();

        // SAC code from bank (settings); default 998314 if not set
        $data['sac_code'] = $bank->sac_code ?? ($data['sac_code'] ?? '998314');

        // Generate invoice title: short_code + " Invoice " + month name + year
        $invoiceDate = isset($data['invoice_date']) ? Carbon::parse($data['invoice_date']) : now();
        $monthName = $invoiceDate->format('F'); // Full month name like "February"
        $year = $invoiceDate->format('Y'); // Full year like "2026"
        $data['invoice_title'] = $project->short_code . ' Invoice ' . $monthName . ' ' . $year;

        // Email subject: use invoice title if not provided
        $data['email_subject'] = !empty($data['email_subject']) ? $data['email_subject'] : $data['invoice_title'];

        $invoice = Invoice::create($data);

        if ($invoice) {
            return redirect()->route('invoices.index')
                ->with('success', __('invoice.create_success', ['attribute' => 'Invoice']));
        } else {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => __('invoice.create_failed', ['attribute' => 'Invoice'])]);
        }
    }

}
