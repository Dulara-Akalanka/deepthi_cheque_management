<?php

namespace App\Http\Controllers;

use App\Models\ChequeDetail;
// use App\Models\DepositDetail;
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
        // $deposits = DepositDetail::all(); // COMMENTED OUT - Deposits feature disabled

        return view('cheque.calendar', [
            'banks' => $banks,
            'cheques' => $cheques,
            // 'deposits' => $deposits, // COMMENTED OUT - Deposits feature disabled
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

        $validated['cheque_settle'] = $request->boolean('cheque_settle');

        ChequeDetail::create($validated);

        return redirect()->route('cheque.calendar')->with('success', 'Cheque added successfully!');
    }

    /**
     * Update a cheque.
     */
    public function updateCheque(Request $request, ChequeDetail $cheque)
    {
        $validated = $request->validate([
            'bank_id' => ['required', 'exists:bank_details,id'],
            'date' => ['required', 'date'],
            'company_name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'cheque_no' => ['required', 'string', 'max:255'],
            'cheque_settle' => ['nullable', 'boolean'],
        ]);

        $validated['cheque_settle'] = $request->boolean('cheque_settle');

        $cheque->update($validated);

        return redirect()->route('cheque.calendar')->with('success', 'Cheque updated successfully!');
    }

    // COMMENTED OUT - Deposits feature disabled
    // /**
    //  * Store a deposit.
    //  */
    // public function storeDeposit(Request $request)
    // {
    //     $validated = $request->validate([
    //         'bank_id' => ['required', 'exists:bank_details,id'],
    //         'deposit_date' => ['required', 'date'],
    //         'deposit_amount' => ['required', 'numeric', 'min:0'],
    //     ]);
    //
    //     DepositDetail::create($validated);
    //
    //     return redirect()->route('cheque.calendar')->with('success', 'Deposit added successfully!');
    // }
    //
    // /**
    //  * Update a deposit.
    //  */
    // public function updateDeposit(Request $request, DepositDetail $deposit)
    // {
    //     $validated = $request->validate([
    //         'bank_id' => ['required', 'exists:bank_details,id'],
    //         'deposit_date' => ['required', 'date'],
    //         'deposit_amount' => ['required', 'numeric', 'min:0'],
    //     ]);
    //
    //     $deposit->update($validated);
    //
    //     return redirect()->route('cheque.calendar')->with('success', 'Deposit updated successfully!');
    // }

    /**
     * Get cheques and deposits for a specific date via AJAX.
     */
    public function getByDate(Request $request)
    {
        $date = $request->query('date');

        $cheques = ChequeDetail::whereDate('date', $date)->with('bank')->get();
        // $deposits = DepositDetail::whereDate('deposit_date', $date)->get(); // COMMENTED OUT - Deposits feature disabled

        return response()->json([
            'cheques' => $cheques,
            // 'deposits' => $deposits, // COMMENTED OUT - Deposits feature disabled
        ]);
    }
}
