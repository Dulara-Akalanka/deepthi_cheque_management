@extends('layouts.app')

@section('content')

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card border-left-primary" style="border-left: 4px solid #3498db;">
            <div class="card-body">
                <div class="text-primary font-weight-bold text-uppercase mb-1">Total Banks</div>
                <div class="h3 mb-0">{{ count($banks) }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card border-left-warning" style="border-left: 4px solid #f39c12;">
            <div class="card-body">
                <div class="text-warning font-weight-bold text-uppercase mb-1">Total Companies</div>
                <div class="h3 mb-0">{{ $companiesCount }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card border-left-danger" style="border-left: 4px solid #e74c3c;">
            <div class="card-body">
                <div class="text-danger font-weight-bold text-uppercase mb-1">Unsettled Cheques</div>
                <div class="h3 mb-0">{{ count($unsettledCheques) }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card border-left-success" style="border-left: 4px solid #27ae60;">
            <div class="card-body">
                <div class="text-success font-weight-bold text-uppercase mb-1">Total Amount Owed</div>
                <div class="h3 mb-0">Rs. {{ number_format($netUnsettledAmount, 2) }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Weekly Summary by Bank -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-list"></i> Unsettled Cheques Summary by Bank
    </div>
    <div class="card-body">
        @if(count($weekSummary) > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Bank Name</th>
                            <th>Unsettled Count</th>
                            <th>Total Amount Owed</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($weekSummary as $summary)
                            @if($summary['unsettledCount'] > 0)
                                <tr>
                                    <td>
                                        <strong>{{ $summary['bank']->bank_name }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger">{{ $summary['unsettledCount'] }}</span>
                                    </td>
                                    <td>
                                        <strong class="text-danger">Rs. {{ number_format($summary['totalAmount'], 2) }}</strong>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#bankDetailsModal{{ $summary['bank']->id }}">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info mb-0">
                <i class="fas fa-info-circle"></i> No unsettled cheques at the moment.
            </div>
        @endif
    </div>
</div>

<!-- Modals for each bank's cheques -->
@foreach($weekSummary as $summary)
    @if($summary['unsettledCount'] > 0)
        <div class="modal fade" id="bankDetailsModal{{ $summary['bank']->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $summary['bank']->bank_name }} - Unsettled Cheques</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Company Name</th>
                                        <th>Cheque No.</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($summary['cheques'] as $cheque)
                                        <tr>
                                            <td>{{ $cheque->date->format('d-M-Y') }}</td>
                                            <td>{{ $cheque->company_name }}</td>
                                            <td>{{ $cheque->cheque_no }}</td>
                                            <td>Rs. {{ number_format($cheque->amount, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="alert alert-warning mt-3 mb-0">
                            <strong>Total Owed: Rs. {{ number_format($summary['totalAmount'], 2) }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach

<style>
    .border-left-primary {
        border-left: 4px solid #3498db !important;
    }
    .border-left-danger {
        border-left: 4px solid #e74c3c !important;
    }
    .border-left-success {
        border-left: 4px solid #27ae60 !important;
    }
    .border-left-warning {
        border-left: 4px solid #f39c12 !important;
    }
</style>
@endsection
