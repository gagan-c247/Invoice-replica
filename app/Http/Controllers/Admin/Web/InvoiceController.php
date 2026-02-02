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
        $data['project_snapshot'] = Project::find($data['project_id'])->toJson();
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
        $data['bank_snapshot'] = Bank::find($data['bank_account_id'])->toJson();
        $data['client_snapshot'] = Client::find($data['client_id'])->toJson();
        $data['project_snapshot'] = Project::find($data['project_id'])->toJson();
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

    public function downloadInvoice()
    {
        $invoice = [
            'client' => 'ABC Technologies',
            'number' => 'INV-001',
            'amount' => '75000'
        ];

        // Render blade to HTML
        $html = view('admin.invoice.invoice-dummy-pdf', compact('invoice'))->render();

        // Create mPDF instance
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
        ]);

        $mpdf->WriteHTML($html);

        // Download PDF
        return response($mpdf->Output('invoice.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="invoice.pdf"');
    }

}
