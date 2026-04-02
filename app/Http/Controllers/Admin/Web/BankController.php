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
     * Single bank settings page – one form, one row in database.
     */
    public function index(Request $request)
    {
        $bank = Bank::orderByDesc('id')->first();
        return view('admin.bank.index', compact('bank'));
    }

    public function create()
    {
        return redirect()->route('setting.index');
    }

    public function edit(Bank $bank)
    {
        return redirect()->route('setting.index');
    }

    public function destroy(Bank $bank): JsonResponse
    {
        $bank->delete();
        return response()->json([
            'success' => true,
            'message' => __('bank.delete_success'),
        ]);
    }

    /**
     * Store bank (only when no record exists – first-time setup).
     */
    public function store(BankRequest $request): JsonResponse
    {
        if (Bank::exists()) {
            return response()->json([
                'success' => false,
                'message' => __('bank.update_success'),
            ], 422);
        }

        $bank = Bank::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => __('bank.create_success'),
            'data' => $bank,
        ]);
    }

    /**
     * Update the single bank record.
     */
    public function update(BankRequest $request, Bank $bank): JsonResponse
    {
        $bank->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => __('bank.update_success'),
            'data' => $bank,
        ]);
    }
}
