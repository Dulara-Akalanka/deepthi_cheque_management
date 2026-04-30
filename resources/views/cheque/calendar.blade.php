@extends('layouts.app')

@section('styles')
<style>
    .calendar-card {
        height: calc(100vh - 210px);
    }

    .calendar-card .card-body {
        height: 100%;
    }

    #calendar {
        height: 100%;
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

    .event-cheque-settled {
        background-color: #2980b9 !important;
        border: none !important;
    }

    .calendar-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1rem;
        align-items: center;
    }

    .calendar-legend .legend-item {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 600;
        color: #2c3e50;
    }

    .calendar-legend .legend-swatch {
        width: 14px;
        height: 14px;
        border-radius: 4px;
        display: inline-block;
    }

    .legend-cheque-unsettled {
        background-color: #e74c3c;
    }

    .legend-cheque-settled {
        background-color: #2980b9;
    }

    .tab-content {
        padding: 1.5rem;
    }

    .modal-body .nav-tabs .nav-link {
        color: #2c3e50;
    }

    .nav-tabs .nav-link {
        color: #2c3e50 !important;
        background-color: #f8f9fa;
        border: none;
        border-bottom: 2px solid transparent;
    }

    .nav-tabs .nav-link.active {
        color: #2c3e50 !important;
        background-color: #ffffff;
        border-bottom: 2px solid #3498db;
    }

    .nav-tabs .nav-link:focus {
        color: #2c3e50 !important;
    }

    @media (max-width: 992px) {
        .calendar-card {
            height: auto;
        }

        #calendar {
            height: auto;
        }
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

<div class="calendar-legend">
    <div class="legend-item">
        <span class="legend-swatch legend-cheque-unsettled"></span>
        <span>Unsettled Cheque</span>
    </div>
    <div class="legend-item">
        <span class="legend-swatch legend-cheque-settled"></span>
        <span>Settled Cheque</span>
    </div>
</div>

<!-- Calendar -->
<div class="card calendar-card">
    <div class="card-body">
        <div id="calendar"></div>
    </div>
</div>

<!-- Modal for Adding Cheque -->
<div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Cheque - <span id="selectedDate"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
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
                            <input type="hidden" name="cheque_settle" value="0">
                            <input class="form-check-input" type="checkbox" id="cheque_settle" name="cheque_settle" value="1">
                            <label class="form-check-label" for="cheque_settle">
                                Mark as Settled
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Add Cheque</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Editing Cheque -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Cheque - <span id="editSelectedDate"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="" method="POST" id="editChequeForm">
                    @csrf
                    @method('PATCH')
                    <div class="form-group">
                        <label class="form-label" for="edit_bank_id">Bank Name</label>
                        <select class="form-select" id="edit_bank_id" name="bank_id" required>
                            <option value="">Select a bank</option>
                            @foreach($banks as $bank)
                                <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_cheque_date">Date</label>
                        <input type="date" class="form-control" id="edit_cheque_date" name="date" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_company_name">Company Name</label>
                        <input type="text" class="form-control" id="edit_company_name" name="company_name" placeholder="Enter company name" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_amount">Amount</label>
                        <input type="number" class="form-control" id="edit_amount" name="amount" placeholder="Enter amount" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_cheque_no">Cheque No.</label>
                        <input type="text" class="form-control" id="edit_cheque_no" name="cheque_no" placeholder="Enter cheque number" required>
                    </div>

                    <div class="form-group">
                        <div class="form-check">
                            <input type="hidden" name="cheque_settle" value="0">
                            <input class="form-check-input" type="checkbox" id="edit_cheque_settle" name="cheque_settle" value="1">
                            <label class="form-check-label" for="edit_cheque_settle">
                                Mark as Settled
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Update Cheque</button>
                </form>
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
            height: '100%',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth'
            },
            events: function(info, successCallback, failureCallback) {
                const events = [];

                // Add cheques
                @foreach($cheques as $cheque)
                    events.push({
                        title: '{{ $cheque->company_name }} ({{ $cheque->cheque_no }})',
                        date: '{{ $cheque->date->format('Y-m-d') }}',
                        className: "{{ $cheque->cheque_settle ? 'event-cheque-settled' : 'event-cheque' }}",
                        extendedProps: {
                            id: '{{ $cheque->id }}',
                            type: 'cheque',
                            bank_id: '{{ $cheque->bank_id }}',
                            amount: '{{ $cheque->amount }}',
                            company_name: '{{ $cheque->company_name }}',
                            cheque_no: '{{ $cheque->cheque_no }}',
                            cheque_settle: {{ $cheque->cheque_settle ? 'true' : 'false' }}
                        }
                    });
                @endforeach

                successCallback(events);
            },
            dateClick: function(info) {
                document.getElementById('selectedDate').textContent = info.dateStr;
                document.getElementById('cheque_date').value = info.dateStr;

                const modal = new bootstrap.Modal(document.getElementById('eventModal'));
                modal.show();
            },
            eventClick: function(info) {
                const eventType = info.event.extendedProps.type;
                const eventDate = info.event.startStr;

                document.getElementById('editSelectedDate').textContent = eventDate;
                const chequeUpdateUrlTemplate = "{{ route('cheque.updateCheque', ['cheque' => '__ID__']) }}";

                if (eventType === 'cheque') {
                    document.getElementById('editChequeForm').action = chequeUpdateUrlTemplate.replace('__ID__', info.event.extendedProps.id);
                    document.getElementById('edit_bank_id').value = info.event.extendedProps.bank_id;
                    document.getElementById('edit_cheque_date').value = eventDate;
                    document.getElementById('edit_company_name').value = info.event.extendedProps.company_name;
                    document.getElementById('edit_amount').value = info.event.extendedProps.amount;
                    document.getElementById('edit_cheque_no').value = info.event.extendedProps.cheque_no;
                    document.getElementById('edit_cheque_settle').checked = !!info.event.extendedProps.cheque_settle;
                }

                const editModal = new bootstrap.Modal(document.getElementById('editModal'));
                editModal.show();
            }
        });

        calendar.render();
    });
</script>
@endsection
@endsection
