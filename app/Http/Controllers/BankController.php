<?php

namespace App\Http\Controllers;

use App\Models\BankDetail;
use App\Models\CompanyDetail;
use Illuminate\Http\Request;

class BankController extends Controller
{
    /**
     * Show the bank management page.
     */
    public function index()
    {
        $banks = BankDetail::all();
        $companies = CompanyDetail::orderBy('company_name')->get();

        return view('bank.index', [
            'banks' => $banks,
            'companies' => $companies,
        ]);
    }

    /**
     * Store a new bank.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:255'],
        ]);

        BankDetail::create($validated + ['status' => 'active']);

        return redirect()->route('bank.index')->with('success', 'Bank added successfully!');
    }

    /**
     * Update bank status.
     */
    public function updateStatus(Request $request, BankDetail $bank)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:active,inactive'],
        ]);

        $bank->update($validated);

        return redirect()->route('bank.index')->with('success', 'Bank status updated!');
    }

    /**
     * Delete a bank.
     */
    public function destroy(BankDetail $bank)
    {
        $bank->delete();
        return redirect()->route('bank.index')->with('success', 'Bank deleted successfully!');
    }
}
