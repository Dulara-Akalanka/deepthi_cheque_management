@extends('layouts.app')

@section('content')

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-filter"></i> Filters
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('records.index') }}" class="row g-3">
            <!-- Cheque Filters -->
            <div class="col-md-3">
                <label class="form-label">Bank Name</label>
                <select class="form-select" name="bank_id">
                    <option value="">All Banks</option>
                    @foreach(\App\Models\BankDetail::all() as $bank)
                        <option value="{{ $bank->id }}" @if(request('bank_id') == $bank->id) selected @endif>
                            {{ $bank->bank_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Company Name</label>
                <input type="text" class="form-control" name="company_name" placeholder="Search company" value="{{ request('company_name') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Cheque No.</label>
                <input type="text" class="form-control" name="cheque_no" placeholder="Search cheque no" value="{{ request('cheque_no') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">From Date</label>
                <input type="date" class="form-control" name="date_from" value="{{ request('date_from') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">To Date</label>
                <input type="date" class="form-control" name="date_to" value="{{ request('date_to') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Settle Status</label>
                <select class="form-select" name="settle_status">
                    <option value="">All</option>
                    <option value="unsettled" @if(request('settle_status') == 'unsettled') selected @endif>Unsettled</option>
                    <option value="settled" @if(request('settle_status') == 'settled') selected @endif>Settled</option>
                </select>
            </div>
            <div class="col-md-3 mt-5">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Apply Filters
                </button>
                <a href="{{ route('records.index') }}" class="btn btn-secondary">
                    <i class="fas fa-redo"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Records Table -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-list"></i> Cheques
        ({{ $records->total() }} records)
    </div>
    <div class="card-body">
        @if($records->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Bank Name</th>
                            <th>Date</th>
                            <th>Company Name</th>
                            <th>Amount</th>
                            <th>Cheque No.</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($records as $cheque)
                            <tr>
                                <td><strong>{{ $cheque->id }}</strong></td>
                                <td>{{ $cheque->bank->bank_name }}</td>
                                <td>{{ $cheque->date->format('d-M-Y') }}</td>
                                <td>{{ $cheque->company_name }}</td>
                                <td>Rs. {{ number_format($cheque->amount, 2) }}</td>
                                <td>{{ $cheque->cheque_no }}</td>
                                <td>
                                    @if($cheque->cheque_settle)
                                        <span class="badge bg-success">Settled</span>
                                    @else
                                        <span class="badge bg-danger">Unsettled</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <nav>
                {{ $records->links() }}
            </nav>
        @else
            <div class="alert alert-info mb-0">
                <i class="fas fa-info-circle"></i> No records found matching your filters.
            </div>
        @endif
    </div>
</div>
@endsection
