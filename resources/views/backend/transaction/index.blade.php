@extends('layouts.admin')
@section('title', 'Dashboard | Transactions')
@section('content')

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title">All Transactions</h5>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($transactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Tenant</th>
                                        <th>House</th>
                                        <th>Month</th>
                                        <th>House Rent</th>
                                        <th>Electric Bill</th>
                                        <th>Water Bill</th>
                                        <th>Total Amount</th>
                                        <th>Payment Date</th>
                                        <th>Method</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transactions as $transaction)
                                    <tr>
                                        <td>{{ $loop->iteration + ($transactions->currentPage() - 1) * $transactions->perPage() }}</td>
                                        <td>{{ $transaction->tenant->name ?? 'N/A' }}</td>
                                        <td>{{ $transaction->house->name ?? 'N/A' }}</td>
                                        <td>{{ date('F Y', strtotime($transaction->month)) }}</td>
                                        <td>{{ number_format($transaction->house_rent, 2) }}</td>
                                        <td>{{ number_format($transaction->electric_bill, 2) }}</td>
                                        <td>{{ number_format($transaction->water_bill, 2) }}</td>
                                        <td><strong>{{ number_format($transaction->total_amount, 2) }} BDT</strong></td>
                                        <td>{{ date('M d, Y', strtotime($transaction->payment_date)) }}</td>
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
                                        <td>
                                            <a href="{{ route('transactions.show', $transaction->id) }}" class="btn btn-outline-info btn-sm">
                                                <i class="bi bi-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="7" class="text-end">Total:</th>
                                        <th>{{ number_format($transactions->sum('total_amount'), 2) }} BDT</th>
                                        <th colspan="4"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-3">
                            {{ $transactions->links() }}
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> No transactions found.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
