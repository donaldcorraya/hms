@extends('layouts.admin')
@section('title', 'Dashboard | Tenant Details')
@section('content')

<style>
    /* Style the image */
    .thumbnail {
      width: 200px;
      cursor: pointer;
      transition: 0.3s;
    }

    /* The lightbox background */
    .lightbox {
      display: none;
      position: fixed;
      z-index: 999;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.8);
    }

    /* The full-size image */
    .lightbox img {
      display: block;
      max-width: 90%;
      max-height: 90%;
      margin: 5% auto;
    }
</style>

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title">Tenant Details</h5>
                        <div>
                            <a href="{{ route('transactions.create.tenant', $tenant->id) }}" class="btn btn-success btn-sm">
                                <i class="bi bi-credit-card"></i> Pay
                            </a>
                            <a href="{{ route('tenants.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-arrow-left"></i> Back to List
                            </a>
                            <a href="{{ route('tenants.edit', $tenant->id) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('tenants.destroy', $tenant->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this tenant?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Success/Error Messages -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Account Balance Section -->
                    @php
                        $currentBalance = $tenant->getCurrentBalance();
                    @endphp
                    <div class="alert {{ $currentBalance > 0 ? 'alert-success' : 'alert-secondary' }} mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1">
                                    <i class="bi bi-wallet2"></i> Account Balance
                                </h5>
                                <h2 class="mb-0">
                                    <strong>{{ number_format($currentBalance, 2) }} BDT</strong>
                                </h2>
                                @if($currentBalance > 0)
                                    <small class="text-muted">Available credit balance</small>
                                @else
                                    <small class="text-muted">No balance available</small>
                                @endif
                            </div>
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#balanceHistoryModal">
                                    <i class="bi bi-clock-history"></i> Balance History
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#adjustBalanceModal">
                                    <i class="bi bi-plus-circle"></i> Adjust Balance
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Tenant Information Section -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <h6 class="text-primary mb-3"><i class="bi bi-person"></i> Personal Information</h6>
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th width="30%">Name</th>
                                        <td>{{ $tenant->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>{{ $tenant->email }}</td>
                                    </tr>
                                    <tr>
                                        <th>Phone</th>
                                        <td>{{ $tenant->phone }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-4">
                            <div class="card mb-3 shadow-sm">
                                <div class="card-body">
                                    <h6 class="text-primary mb-3"><i class="bi bi-image"></i> Tenant Photo</h6>
                                    @if($tenant->image)
                                        <img src="{{ asset($tenant->image) }}" 
                                             alt="Tenant Photo" 
                                             class="thumbnail img-fluid rounded mb-3" 
                                             onclick="openLightbox(this.src)">
                                    @else
                                        <div class="text-center p-4 bg-light rounded mb-3">
                                            <i class="bi bi-person-circle" style="font-size: 120px; color: #ccc;"></i>
                                            <p class="text-muted mt-2">No photo available</p>
                                        </div>
                                    @endif
                                    
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <h6 class="text-primary mb-3"><i class="bi bi-card-image"></i> NID Card Photo</h6>
                                    @if($tenant->nid)
                                        <img src="{{ asset($tenant->nid) }}"
                                             alt="NID Card Photo"
                                             class="thumbnail img-fluid rounded mb-2"
                                             onclick="openLightbox(this.src)">
                                    @else
                                        <div class="text-center p-4 bg-light rounded">
                                            <i class="bi bi-card-heading" style="font-size: 120px; color: #ccc;"></i>
                                            <p class="text-muted mt-2">No NID card photo available</p>
                                        </div>
                                    @endif
                        </div>
                    </div>

                    <!-- Property Information Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3"><i class="bi bi-house"></i> Property Information</h6>
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th width="30%">House Name</th>
                                        <td>{{ $tenant->house->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Flat Number</th>
                                        <td>
                                            @if($tenant->flat->count() > 0)
                                                @foreach($tenant->flat as $flatDetails)
                                                    <span class="badge bg-info">{{ $flatDetails->name }}</span>
                                                @endforeach
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Monthly Rent</th>
                                        <td>
                                            @if($tenant->flat->count() > 0)
                                                @foreach($tenant->flat as $flatDetails)
                                                    {{ number_format($flatDetails->monthly_rent, 2) }} BDT
                                                @endforeach
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Move In Date</th>
                                        <td>
                                            @if($tenant->move_in_date)
                                                @if(is_numeric($tenant->move_in_date))
                                                    {{ date('l, F j, Y', $tenant->move_in_date) }}
                                                @else
                                                    {{ date('l, F j, Y', strtotime($tenant->move_in_date)) }}
                                                @endif
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Move Out Date</th>
                                        <td>
                                            @if($tenant->move_out_date)
                                                @if(is_numeric($tenant->move_out_date))
                                                    {{ date('l, F j, Y', $tenant->move_out_date) }}
                                                @else
                                                    {{ date('l, F j, Y', strtotime($tenant->move_out_date)) }}
                                                @endif
                                            @else
                                                Currently Active
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Rental Payment History Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3"><i class="bi bi-cash-stack"></i> Rental Payment History</h6>
                            @if($tenant->rents->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Month</th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                                <th>Payment Date</th>
                                                <th>Note</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($tenant->rents as $rent)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    @if(is_numeric($rent->month))
                                                        {{ date('F Y', $rent->month) }}
                                                    @else
                                                        {{ date('F Y', strtotime($rent->month)) }}
                                                    @endif
                                                </td>
                                                <td>{{ number_format($rent->amount, 2) }} BDT</td>
                                                <td>
                                                    @if($rent->status == 'paid')
                                                        <span class="badge bg-success">Paid</span>
                                                    @elseif($rent->status == 'pending')
                                                        <span class="badge bg-warning">Pending</span>
                                                    @else
                                                        <span class="badge bg-danger">{{ ucfirst($rent->status) }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($rent->payment_date)
                                                        @if(is_numeric($rent->payment_date))
                                                            {{ date('M d, Y', $rent->payment_date) }}
                                                        @else
                                                            {{ date('M d, Y', strtotime($rent->payment_date)) }}
                                                        @endif
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                                <td>{{ $rent->note ?? '-' }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle"></i> No rental payment history available for this tenant.
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Electric Meter Bills Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3"><i class="bi bi-lightning"></i> Electric Meter Bills</h6>

                            @if($tenant->flat->count() > 0)
                                @php
                                    $hasElectricBills = false;
                                    foreach($tenant->flat as $flatDetails) {
                                        if($flatDetails->getElectricityMonthlyBill && $flatDetails->getElectricityMonthlyBill->count() > 0) {
                                            $hasElectricBills = true;
                                            break;
                                        }
                                    }
                                @endphp

                                @if($hasElectricBills)
                                    @foreach($tenant->flat as $flatDetails)
                                        @if($flatDetails->electricityBills)
                                            <div class="alert alert-light border mb-3">
                                                <strong><i class="bi bi-speedometer2"></i> Meter Information:</strong> 
                                                Meter Number: <span class="badge bg-primary">{{ $flatDetails->electricityBills->meter_number ?? 'N/A' }}</span> | 
                                                Account Number: <span class="badge bg-info">{{ $flatDetails->electricityBills->account_number ?? 'N/A' }}</span>
                                            </div>
                                        @endif
                                    @endforeach
                                    
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Month/Year</th>
                                                    <th>Current Reading</th>
                                                    <th>Previous Reading</th>
                                                    <th>Units Consumed</th>
                                                    <th>Monthly Bill</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($tenant->flat as $flatDetails)
                                                    @if($flatDetails->getElectricityMonthlyBill && $flatDetails->getElectricityMonthlyBill->count() > 0)
                                                        @foreach($flatDetails->getElectricityMonthlyBill as $bill)
                                                        <tr>
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td>{{ $bill->month_year ?? 'N/A' }}</td>
                                                            <td>{{ $bill->current_reading ?? 'N/A' }}</td>
                                                            <td>{{ $bill->previous_reading ?? 'N/A' }}</td>
                                                            <td>{{ isset($bill->current_reading) && isset($bill->previous_reading) ? ($bill->current_reading - $bill->previous_reading) : 'N/A' }}</td>
                                                            <td>{{ number_format($bill->monthly_bill, 2) }} BDT</td>
                                                        </tr>
                                                        @endforeach
                                                    @endif
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i> No electric meter bills available for this tenant.
                                    </div>
                                @endif
                            @else
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle"></i> No flat assigned to view electric meter bills.
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Transaction History Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3"><i class="bi bi-receipt-cutoff"></i> Transaction History</h6>
                            @if($tenant->transactions && $tenant->transactions->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Month</th>
                                                <th>House Rent</th>
                                                <th>Electric Bill</th>
                                                <th>Water Bill</th>
                                                <th>Gas Bill</th>
                                                <th>Others</th>
                                                <th>Total</th>
                                                <th>Payment Date</th>
                                                <th>Method</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($tenant->transactions as $transaction)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    @if(is_numeric($transaction->month))
                                                        {{ date('F Y', $transaction->month) }}
                                                    @else
                                                        {{ date('F Y', strtotime($transaction->month)) }}
                                                    @endif
                                                </td>
                                                <td>{{ number_format($transaction->house_rent, 2) }}</td>
                                                <td>{{ number_format($transaction->electric_bill, 2) }}</td>
                                                <td>{{ number_format($transaction->water_bill, 2) }}</td>
                                                <td>{{ number_format($transaction->gas_bill, 2) }}</td>
                                                <td>{{ number_format($transaction->others, 2) }}</td>
                                                <td><strong>{{ number_format($transaction->total_amount, 2) }} BDT</strong></td>
                                                <td>
                                                    @if(is_numeric($transaction->payment_date))
                                                        {{ date('M d, Y', $transaction->payment_date) }}
                                                    @else
                                                        {{ date('M d, Y', strtotime($transaction->payment_date)) }}
                                                    @endif
                                                </td>
                                                <td><span class="badge bg-secondary">{{ ucfirst($transaction->payment_method) }}</span></td>
                                                <td>
                                                    @if($transaction->status == 'paid')
                                                        <span class="badge bg-success">Paid</span>
                                                    @elseif($transaction->status == 'pending')
                                                        <span class="badge bg-warning">Pending</span>
                                                    @else
                                                        <span class="badge bg-danger">{{ ucfirst($transaction->status) }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle"></i> No transaction history available for this tenant.
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Lightbox for image -->
<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <img id="lightbox-img" src="" alt="Full Size Image">
</div>

<!-- Balance History Modal -->
<div class="modal fade" id="balanceHistoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-clock-history"></i> Balance Transaction History</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @if($tenant->balances->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Source</th>
                                    <th>Description</th>
                                    <th>Reference</th>
                                    <th>By</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tenant->balances as $balance)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ date('M d, Y H:i', strtotime($balance->created_at)) }}</td>
                                    <td>
                                        @if($balance->type == 'credit')
                                            <span class="badge bg-success">Credit (+)</span>
                                        @else
                                            <span class="badge bg-danger">Debit (-)</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>
                                            @if($balance->type == 'credit')
                                                +{{ number_format($balance->amount, 2) }}
                                            @else
                                                -{{ number_format($balance->amount, 2) }}
                                            @endif
                                        </strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $balance->source ?? 'N/A')) }}</span>
                                    </td>
                                    <td>{{ $balance->description ?? '-' }}</td>
                                    <td>{{ $balance->transaction_reference ?? '-' }}</td>
                                    <td>{{ $balance->creator->name ?? 'System' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No balance transactions yet.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Adjust Balance Modal -->
<div class="modal fade" id="adjustBalanceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('tenants.adjust-balance', $tenant->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Adjust Balance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Adjustment Type <span class="text-danger">*</span></label>
                        <select class="form-select" name="type" required>
                            <option value="credit">Add Balance (Credit)</option>
                            <option value="debit">Deduct Balance (Debit)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount (BDT) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control" name="amount" required min="0.01">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="description" rows="3" required placeholder="Enter reason for adjustment"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reference Number (Optional)</label>
                        <input type="text" class="form-control" name="transaction_reference" placeholder="Enter reference number if any">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Apply Adjustment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openLightbox(src) {
        document.getElementById('lightbox').style.display = 'block';
        document.getElementById('lightbox-img').src = src;
    }

    function closeLightbox() {
        document.getElementById('lightbox').style.display = 'none';
    }
</script>

@endsection
