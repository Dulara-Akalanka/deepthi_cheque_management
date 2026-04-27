@extends('layouts.app')

@section('title', 'Bank Management')

@section('content')
<div class="content-header">
    <h2><i class="fas fa-university"></i> Bank Management</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBankModal">
        <i class="fas fa-plus"></i> Add New Bank
    </button>
</div>

<!-- Banks Table -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-list"></i> All Banks
    </div>
    <div class="card-body">
        @if(count($banks) > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Bank Name</th>
                            <th>Status</th>
                            <th>Created On</th>
                            <th>Updated On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($banks as $bank)
                            <tr>
                                <td><strong>{{ $bank->id }}</strong></td>
                                <td>{{ $bank->bank_name }}</td>
                                <td>
                                    @if($bank->status == 'active')
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $bank->created_at->format('d-M-Y H:i') }}</td>
                                <td>{{ $bank->updated_at->format('d-M-Y H:i') }}</td>
                                <td>
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editBankModal{{ $bank->id }}">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <form action="{{ route('bank.destroy', $bank) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info mb-0">
                <i class="fas fa-info-circle"></i> No banks found. Create one to get started!
            </div>
        @endif
    </div>
</div>

<!-- Add Bank Modal -->
<div class="modal fade" id="addBankModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Bank</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('bank.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="bank_name">Bank Name</label>
                        <input type="text" class="form-control" id="bank_name" name="bank_name" placeholder="Enter bank name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Bank</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Bank Status Modals -->
@foreach($banks as $bank)
    <div class="modal fade" id="editBankModal{{ $bank->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Bank Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('bank.updateStatus', $bank) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <p><strong>Bank:</strong> {{ $bank->bank_name }}</p>
                        <div class="mb-3">
                            <label class="form-label" for="status_{{ $bank->id }}">Status</label>
                            <select class="form-select" id="status_{{ $bank->id }}" name="status" required>
                                <option value="active" @if($bank->status == 'active') selected @endif>Active</option>
                                <option value="inactive" @if($bank->status == 'inactive') selected @endif>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection
