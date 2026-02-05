<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\InvoiceRequest;
use App\Models\ActivityLog;
use App\Models\Bank;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Project;
use Illuminate\Http\Request;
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
        $allBank = Bank::orderByDesc('is_default')->get();
        return view('admin.invoice.create',compact('allClient','allProject','allBank'))->render();
    }

    public function store(InvoiceRequest $request)
    {

        $data = $request->validated();
        $data['bank_snapshot'] = $bank = Bank::orderByDesc('is_default')->first();
        $data['bank_account_id'] = $bank->id;
        $data['project_snapshot'] = $project =Project::find($data['project_id']);
        $data['client_snapshot'] = Client::find($project->client_id);
        $data['client_id'] = $project->client_id;
        $data['invoice_number'] = Invoice::generateInvoiceNumber();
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
        $allClient = Client::get();
        $allProject = Project::get();
        $allBank = Bank::orderByDesc('is_default')->get();
        return view('admin.invoice.create', compact('invoice', 'allClient', 'allProject', 'allBank'));
    }

    public function update(InvoiceRequest $request, $id)
    {
        $data = $request->validated();
        $data['bank_snapshot'] = $bank = Bank::orderByDesc('is_default')->first();
        $data['bank_account_id'] = $bank->id;
        $data['project_snapshot'] = $project =Project::find($data['project_id']);
        $data['client_snapshot'] = Client::find($project->client_id);
        $data['client_id'] = $project->client_id;
        $invoice = Invoice::findOrFail($id);

        if ($data['status'] == 'approved') {
            $data['approved_at'] = now();
            $data['approved_by'] = auth()->id();
        }

        $invoice->update($data);

        if ($invoice) {
            return response()->json([
                'success' => true,
                'message' => __('invoice.update_success', ['attribute' => 'Invoice']),
                'data' => $invoice
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => __('invoice.update_failed', ['attribute' => 'Invoice'])
            ], 422);
        }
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

        $company = [
            'name' => 'Chapter247 Infotech',
            'address' => 'Apollo Gold Plaza',
            "city_state_country" => 'Indore, India',
            'email' => 'info@chapter247.com',
            'logo' => 'https://invoice.c247.website/admin/images/logo/Chapter247LOGO.png'
            // 'logo' => null
        ];

        $client = [
            'name' => $invoice->client_snapshot['name'] ?? null,
            'address' => $invoice->client_snapshot['address_line_1'].' '.($invoice->client_snapshot['address_line_2'] ?? null),
            "city_state_country" => $invoice->client_snapshot['city'].' '.$invoice->client_snapshot['state'].' '.$invoice->client_snapshot['country'].' '.$invoice->client_snapshot['postal_code'],
            'email' => $invoice->client_snapshot['email'] ?? null,
            'phone' => $invoice->client_snapshot['phone'] ?? null
        ];

        $bankInformation = [
            'bank_name' => $invoice->bank_snapshot['bank_name'],
            'ifsc_code' => $invoice->bank_snapshot['ifsc_code'],
            'account_number' => $invoice->bank_snapshot['account_number'],
            'account_holder' => $invoice->bank_snapshot['account_holder_name']
        ];

        $html = view('admin.invoice.pdf.template', compact(
            'invoice',
            'company',
            'client',
            'bankInformation'
            ))->render();

            $mpdf = new Mpdf(['tempDir' => storage_path('mpdf')]);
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

}
