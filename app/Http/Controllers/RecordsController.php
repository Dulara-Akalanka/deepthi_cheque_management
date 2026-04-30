<?php

namespace App\Http\Controllers;

use App\Models\ChequeDetail;
// use App\Models\DepositDetail;
use Illuminate\Http\Request;

class RecordsController extends Controller
{
    /**
     * Show all records with filtering.
     */
    public function index(Request $request)
    {
        $recordType = $request->query('type', 'cheque');

        // COMMENTED OUT - Deposits feature disabled
        // if ($recordType === 'deposit') {
        //     $records = $this->getFilteredDeposits($request);
        //     $columns = ['id', 'deposit_date', 'deposit_amount', 'created_on', 'updated_on'];
        // } else {
            $records = $this->getFilteredCheques($request);
            $columns = ['id', 'bank_id', 'date', 'company_name', 'amount', 'cheque_no', 'cheque_settle', 'created_on', 'updated_on'];
        // }

        return view('records.index', [
            'records' => $records,
            'recordType' => $recordType,
            'columns' => $columns,
        ]);
    }

    /**
     * Get filtered cheques.
     */
    private function getFilteredCheques(Request $request)
    {
        $query = ChequeDetail::query()->with('bank');

        if ($request->filled('bank_id')) {
            $query->where('bank_id', $request->query('bank_id'));
        }

        if ($request->filled('company_name')) {
            $query->where('company_name', 'like', '%' . $request->query('company_name') . '%');
        }

        if ($request->filled('cheque_no')) {
            $query->where('cheque_no', 'like', '%' . $request->query('cheque_no') . '%');
        }

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->query('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->query('date_to'));
        }

        if ($request->filled('settle_status')) {
            $settle = $request->query('settle_status') === 'settled';
            $query->where('cheque_settle', $settle);
        }

        return $query->paginate(25);
    }

    // COMMENTED OUT - Deposits feature disabled
    // /**
    //  * Get filtered deposits.
    //  */
    // private function getFilteredDeposits(Request $request)
    // {
    //     $query = DepositDetail::query();
    //
    //     if ($request->filled('date_from')) {
    //         $query->whereDate('deposit_date', '>=', $request->query('date_from'));
    //     }
    //
    //     if ($request->filled('date_to')) {
    //         $query->whereDate('deposit_date', '<=', $request->query('date_to'));
    //     }
    //
    //     if ($request->filled('amount_from')) {
    //         $query->where('deposit_amount', '>=', $request->query('amount_from'));
    //     }
    //
    //     if ($request->filled('amount_to')) {
    //         $query->where('deposit_amount', '<=', $request->query('amount_to'));
    //     }
    //
    //     return $query->paginate(25);
    // }
}
