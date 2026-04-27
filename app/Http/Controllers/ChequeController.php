<?php

namespace App\Http\Controllers;

use App\Models\ChequeDetail;
use App\Models\DepositDetail;
use App\Models\BankDetail;
use Illuminate\Http\Request;

class ChequeController extends Controller
{
    /**
     * Show the calendar page.
     */
    public function calendar()
    {
        $banks = BankDetail::where('status', 'active')->get();
        $cheques = ChequeDetail::all();
        $deposits = DepositDetail::all();

        return view('cheque.calendar', [
            'banks' => $banks,
            'cheques' => $cheques,
            'deposits' => $deposits,
        ]);
    }

    /**
     * Store a cheque.
     */
    public function storeCheque(Request $request)
    {
        $validated = $request->validate([
            'bank_id' => ['required', 'exists:bank_details,id'],
            'date' => ['required', 'date'],
            'company_name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'cheque_no' => ['required', 'string', 'max:255'],
            'cheque_settle' => ['nullable', 'boolean'],
        ]);

        $validated['cheque_settle'] = $request->has('cheque_settle');

        ChequeDetail::create($validated);

        return redirect()->route('cheque.calendar')->with('success', 'Cheque added successfully!');
    }

    /**
     * Store a deposit.
     */
    public function storeDeposit(Request $request)
    {
        $validated = $request->validate([
            'deposit_date' => ['required', 'date'],
            'deposit_amount' => ['required', 'numeric', 'min:0'],
        ]);

        DepositDetail::create($validated);

        return redirect()->route('cheque.calendar')->with('success', 'Deposit added successfully!');
    }

    /**
     * Get cheques and deposits for a specific date via AJAX.
     */
    public function getByDate(Request $request)
    {
        $date = $request->query('date');

        $cheques = ChequeDetail::whereDate('date', $date)->with('bank')->get();
        $deposits = DepositDetail::whereDate('deposit_date', $date)->get();

        return response()->json([
            'cheques' => $cheques,
            'deposits' => $deposits,
        ]);
    }
}
