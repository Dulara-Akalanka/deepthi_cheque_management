@extends('layouts.app')

@section('title', 'Cheque Calendar')

@section('styles')
<style>
    #calendar {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        padding: 1.5rem;
    }

    .fc-button-primary {
        background-color: #3498db !important;
        border-color: #3498db !important;
    }

    .fc-button-primary:not(:disabled).fc-button-active {
        background-color: #2980b9 !important;
        border-color: #2980b9 !important;
    }

    .fc-daygrid-day:hover {
        background-color: #f8f9fa;
    }

    .fc-daygrid-day.fc-day-today {
        background-color: #e8f4f8 !important;
    }

    .event-cheque {
        background-color: #e74c3c !important;
        border: none !important;
    }

    .event-deposit {
        background-color: #27ae60 !important;
        border: none !important;
    }

    .tab-content {
        padding: 1.5rem;
    }

    .nav-tabs .nav-link {
        color: #666;
        border: none;
        border-bottom: 2px solid transparent;
    }

    .nav-tabs .nav-link.active {
        color: #2c3e50;
        background-color: transparent;
        border-bottom: 2px solid #3498db;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
</style>
@endsection

@section('content')
<div class="content-header">
    <h2><i class="fas fa-calendar"></i> Cheque Calendar</h2>
</div>

<!-- Calendar -->
<div class="card">
    <div class="card-body">
        <div id="calendar"></div>
    </div>
</div>

<!-- Modal for Adding Cheque and Deposit -->
<div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Transaction - <span id="selectedDate"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Tabs -->
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="cheque-tab" data-bs-toggle="tab" data-bs-target="#cheque-pane" type="button" role="tab">
                            <i class="fas fa-receipt"></i> Cheque
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="deposit-tab" data-bs-toggle="tab" data-bs-target="#deposit-pane" type="button" role="tab">
                            <i class="fas fa-money-bill"></i> Deposit
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content">
                    <!-- Cheque Tab -->
                    <div class="tab-pane fade show active" id="cheque-pane" role="tabpanel">
                        <form action="{{ route('cheque.storeCheque') }}" method="POST" id="chequeForm">
                            @csrf
                            <div class="form-group">
                                <label class="form-label" for="bank_id">Bank Name</label>
                                <select class="form-select" id="bank_id" name="bank_id" required>
                                    <option value="">Select a bank</option>
                                    @foreach($banks as $bank)
                                        <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="cheque_date">Date</label>
                                <input type="date" class="form-control" id="cheque_date" name="date" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="company_name">Company Name</label>
                                <input type="text" class="form-control" id="company_name" name="company_name" placeholder="Enter company name" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="amount">Amount</label>
                                <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter amount" step="0.01" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="cheque_no">Cheque No.</label>
                                <input type="text" class="form-control" id="cheque_no" name="cheque_no" placeholder="Enter cheque number" required>
                            </div>

                            <div class="form-group">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="cheque_settle" name="cheque_settle">
                                    <label class="form-check-label" for="cheque_settle">
                                        Mark as Settled
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Add Cheque</button>
                        </form>
                    </div>

                    <!-- Deposit Tab -->
                    <div class="tab-pane fade" id="deposit-pane" role="tabpanel">
                        <form action="{{ route('cheque.storeDeposit') }}" method="POST" id="depositForm">
                            @csrf
                            <div class="form-group">
                                <label class="form-label" for="deposit_date">Deposit Date</label>
                                <input type="date" class="form-control" id="deposit_date" name="deposit_date" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="deposit_amount">Deposit Amount</label>
                                <input type="number" class="form-control" id="deposit_amount" name="deposit_amount" placeholder="Enter deposit amount" step="0.01" required>
                            </div>

                            <button type="submit" class="btn btn-success w-100">Add Deposit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');
        
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,listMonth'
            },
            events: function(info, successCallback, failureCallback) {
                const events = [];
                
                // Add cheques
                @foreach($cheques as $cheque)
                    events.push({
                        title: '{{ $cheque->company_name }} ({{ $cheque->cheque_no }})',
                        date: '{{ $cheque->date->format('Y-m-d') }}',
                        className: 'event-cheque',
                        extendedProps: {
                            type: 'cheque',
                            amount: '{{ $cheque->amount }}'
                        }
                    });
                @endforeach
                
                // Add deposits
                @foreach($deposits as $deposit)
                    events.push({
                        title: 'Deposit: ₹{{ $deposit->deposit_amount }}',
                        date: '{{ $deposit->deposit_date->format('Y-m-d') }}',
                        className: 'event-deposit',
                        extendedProps: {
                            type: 'deposit',
                            amount: '{{ $deposit->deposit_amount }}'
                        }
                    });
                @endforeach
                
                successCallback(events);
            },
            dateClick: function(info) {
                document.getElementById('selectedDate').textContent = info.dateStr;
                document.getElementById('cheque_date').value = info.dateStr;
                document.getElementById('deposit_date').value = info.dateStr;
                
                const modal = new bootstrap.Modal(document.getElementById('eventModal'));
                modal.show();
            }
        });
        
        calendar.render();
    });
</script>
@endsection
@endsection
