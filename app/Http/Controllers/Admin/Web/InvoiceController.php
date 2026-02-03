<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\InvoiceRequest;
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
            $allInvoices = Invoice::paginate(50);
            return response()->json(['data' => $allInvoices], status: 200);
        }
        return view('admin.invoice.index');
    }

    public function create()
    {
        $allClient = Client::get();
        $allProject = Project::get();
        $allBank = Bank::orderByDesc('is_default')->get();
        return view('admin.invoice.create',compact('allClient','allProject','allBank'));
    }

    public function store(InvoiceRequest $request)
    {

        $data = $request->validated();
        $data['bank_snapshot'] = Bank::find($data['bank_account_id'])->toJson();
        $data['client_snapshot'] = Client::find($data['client_id'])->toJson();
        $data['invoice_number'] = Invoice::generateInvoiceNumber();
        $invoice =Invoice::create($data);

        if ($invoice) {
            return redirect()->route('invoices.index')->with('success', __('invoice.create_success', ['attribute' => 'Invoice']));
        } else {
            return redirect()->back()->with('error', __('invoice.create_failed', ['attribute' => 'Invoice']))->withInput();
        }
    }

    public function edit(Invoice $invoice)
    {
        $allClient = Client::get();
        $allProject = Project::get();
        $allBank = Bank::orderByDesc('is_default')->get();
        return view('admin.invoice.create', compact('invoice', 'allClient', 'allProject', 'allBank'));
    }

    public function update(InvoiceRequest $request, Invoice $invoice)
    {
         $data = $request->validated();
        $data['bank_snapshot'] = Bank::find($data['bank_account_id']);
        $data['client_snapshot'] = Client::find($data['client_id']);

        $invoice->update($data);

        return redirect()->route('invoices.index')
            ->with('success', __('invoice.update_success'));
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
            // 'logo' => asset('admin/images/logo/Chapter247LOGO.png')
            'logo' => null
        ];

        $client = [
            'name' => $invoice->client_snapshot['name'] ?? null,
            'address' => $invoice->client_snapshot['address_line_1'].' '.($invoice->client_snapshot['address_line_2'] ?? null),
            "city_state_country" => $invoice->client_snapshot['city'].' '.$invoice->client_snapshot['state'].' '.$invoice->client_snapshot['country'].' '.$invoice->client_snapshot['postal_code'],
            'email' => $invoice->client_snapshot['email'] ?? null,
            'phone' => $invoice->client_snapshot['phone'] ?? null
        ];


        $html = view('admin.invoice.pdf.template', compact(
            'invoice',
            'company',
            'client'
        ))->render();

        $mpdf = new Mpdf();
        $mpdf->WriteHTML($html);

        return $mpdf->Output($invoice->invoice_number.'-'.date('Ymdhis').'.pdf', 'I');

    }

}
