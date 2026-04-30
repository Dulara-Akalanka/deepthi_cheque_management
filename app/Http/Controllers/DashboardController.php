<?php

namespace App\Http\Controllers;

use App\Models\BankDetail;
use App\Models\ChequeDetail;
use App\Models\CompanyDetail;
// use App\Models\DepositDetail;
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

        $companiesCount = CompanyDetail::count();

        // Get today's date
        $today = Carbon::now()->endOfDay();

        // Get unsettled cheques with maturity date up to TODAY
        // Only count cheques that are NOT yet settled and are due by now
        $unsettledCheques = ChequeDetail::where('cheque_settle', false)
            ->whereDate('date', '<=', $today)
            ->get();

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

        // Total amount owed across all banks
        $netUnsettledAmount = $unsettledCheques->sum('amount');

        return view('dashboard', [
            'banks' => $banks,
            'weekSummary' => $weekSummary,
            'unsettledCheques' => $unsettledCheques,
            'companiesCount' => $companiesCount,
            'netUnsettledAmount' => $netUnsettledAmount,
        ]);
    }
}
