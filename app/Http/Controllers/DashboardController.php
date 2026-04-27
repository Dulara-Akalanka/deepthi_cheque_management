<?php

namespace App\Http\Controllers;

use App\Models\BankDetail;
use App\Models\ChequeDetail;
use App\Models\DepositDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the dashboard.
     */
    public function index()
    {
        // Get all banks
        $banks = BankDetail::where('status', 'active')->get();

        // Get unsettled cheques
        $unsettledCheques = ChequeDetail::where('cheque_settle', false)->get();

        // Get this week's summary
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $weekSummary = [];
        foreach ($banks as $bank) {
            $unsettledForBank = $unsettledCheques->where('bank_id', $bank->id);
            $totalAmount = $unsettledForBank->sum('amount');
            
            $weekSummary[] = [
                'bank' => $bank,
                'unsettledCount' => $unsettledForBank->count(),
                'totalAmount' => $totalAmount,
                'cheques' => $unsettledForBank->values(),
            ];
        }

        return view('dashboard', [
            'banks' => $banks,
            'weekSummary' => $weekSummary,
            'unsettledCheques' => $unsettledCheques,
        ]);
    }
}
