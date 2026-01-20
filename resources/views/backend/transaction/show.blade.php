@extends('layouts.admin')
@section('title', 'Dashboard | Transaction Details')
@section('content')

<section class="section">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title">Transaction Receipt</h5>
                        <div>
                            <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-arrow-left"></i> Back to List
                            </a>
                            <a href="{{ route('tenants.show', $transaction->tenant_id) }}" class="btn btn-outline-info btn-sm">
                                <i class="bi bi-person"></i> View Tenant
                            </a>
                            <button onclick="window.print()" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-printer"></i> Print
                            </button>
                        </div>
                    </div>

                    <!-- Transaction Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3"><i class="bi bi-person-circle"></i> Tenant Information</h6>
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th width="40%">Name</th>
                                        <td>{{ $transaction->tenant->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>{{ $transaction->tenant->email ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Phone</th>
                                        <td>{{ $transaction->tenant->phone ?? 'N/A' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3"><i class="bi bi-house"></i> Property Information</h6>
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th width="40%">House</th>
                                        <td>{{ $transaction->house->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Flat</th>
                                        <td>{{ $transaction->flat->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Month</th>
                                        <td>{{ date('F Y', strtotime($transaction->month)) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Bill Breakdown -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3"><i class="bi bi-receipt"></i> Bill Breakdown</h6>
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Description</th>
                                        <th class="text-end">Amount (BDT)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>House Rent</td>
                                        <td class="text-end">{{ number_format($transaction->house_rent, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Electric Bill</td>
                                        <td class="text-end">{{ number_format($transaction->electric_bill, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Water Bill</td>
                                        <td class="text-end">{{ number_format($transaction->water_bill, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Gas Bill</td>
                                        <td class="text-end">{{ number_format($transaction->gas_bill, 2) }}</td>
                                    </tr>
                                    @if($transaction->others > 0)
                                    <tr>
                                        <td>Others</td>
                                        <td class="text-end">{{ number_format($transaction->others, 2) }}</td>
                                    </tr>
                                    @endif
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th>Total Amount</th>
                                        <th class="text-end">{{ number_format($transaction->total_amount, 2) }} BDT</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Payment Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3"><i class="bi bi-credit-card"></i> Payment Information</h6>
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th width="30%">Payment Date</th>
                                        <td>{{ date('l, F j, Y', strtotime($transaction->payment_date)) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Payment Method</th>
                                        <td><span class="badge bg-secondary">{{ ucfirst($transaction->payment_method) }}</span></td>
                                    </tr>
                                    <tr>
                                        <th>Transaction Reference</th>
                                        <td>{{ $transaction->transaction_reference ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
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
                                    @if($transaction->note)
                                    <tr>
                                        <th>Note</th>
                                        <td>{{ $transaction->note }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <th>Transaction Date</th>
                                        <td>{{ $transaction->created_at->format('M d, Y h:i A') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection
