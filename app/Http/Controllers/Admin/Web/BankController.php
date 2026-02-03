<?php

namespace App\Http\Controllers\Admin\Web;

use App\Models\Bank;
use Illuminate\Http\Request;
use App\Http\Requests\BankRequest;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;


class BankController extends Controller
{
    /**
     * List banks
     */
    public function index(Request $request)
    {
        if ($request->expectsJson()) {
            $allBank = Bank::orderByDesc('created_at')->paginate(50);
            return response()->json(['data' => $allBank], 200);
        }
        return view('admin.bank.index');
    }

    public function create() {
        return view('admin.bank.create');
    }


    /**
     * Store bank
     */
    public function store(BankRequest $request)
    {
        // If default is selected, reset others
        if ($request->boolean('is_default')) {
            Bank::where('is_default', true)->update(['is_default' => false]);
        }

        $bank = Bank::create($request->validated());

         if ($bank) {
            return redirect()->route('banks.index')->with('success', __('bank.create_success', ['attribute' => 'Bank']));
        } else {
            return redirect()->back()->with('error', __('bank.create_failed', ['attribute' => 'Bank']))->withInput();
        }
    }

    /**
     * Show single bank
     */
    public function edit(Bank $bank)
    {
        return view('admin.bank.create', compact('bank'));
    }

    /**
     * Update bank
     */
    public function update(BankRequest $request, Bank $bank): JsonResponse
    {
        if ($request->boolean('is_default')) {
            Bank::where('id', '!=', $bank->id)
                ->update(['is_default' => false]);
        }

        $bank->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Bank updated successfully',
            'data' => $bank
        ]);
    }

    /**
     * Delete bank
     */
    public function destroy(Bank $bank): JsonResponse
    {
        $bank->delete();

        return response()->json([
            'success' => true,
            'message' => 'Bank deleted successfully'
        ]);
    }
}
