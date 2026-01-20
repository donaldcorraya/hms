@extends('layouts.admin')
@section('title', 'Dashboard | Make Payment')
@section('content')

<section class="section">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title">Make Payment</h5>
                        <a href="{{ route('tenants.show', $tenant->id) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Back to Tenant
                        </a>
                    </div>

                    <!-- Tenant Information -->
                    <div class="alert alert-info">
                        <h6 class="mb-2"><i class="bi bi-person-circle"></i> Tenant Information</h6>
                        <p class="mb-1"><strong>Name:</strong> {{ $tenant->name }}</p>
                        <p class="mb-1"><strong>House:</strong> {{ $tenant->house->name ?? 'N/A' }}</p>
                        <p class="mb-0">
                            <strong>Flat:</strong>
                            @if($tenant->flat->count() > 0)
                                @foreach($tenant->flat as $flatDetails)
                                    <span class="badge bg-info">{{ $flatDetails->name }}</span>
                                @endforeach
                            @else
                                N/A
                            @endif
                        </p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('transactions.store') }}" method="POST" id="paymentForm">
                        @csrf

                        <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">
                        <input type="hidden" name="house_id" value="{{ $tenant->house_id }}">
                        <input type="hidden" name="flat_id" value="{{ $tenant->flat->first()->id ?? '' }}">

                        <div class="row g-3">
                            <!-- Month Selection -->
                            <div class="col-md-6">
                                <label for="month" class="form-label">Payment Month <span class="text-danger">*</span></label>
                                <select class="form-select @error('month') is-invalid @enderror" id="month" name="month" required>
                                    <option value="">Select Month</option>
                                    @foreach($availableMonths as $month)
                                        <option value="{{ $month }}" {{ old('month') == $month ? 'selected' : '' }}>
                                            {{ date('F Y', strtotime($month)) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('month')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Payment Date -->
                            <div class="col-md-6">
                                <label for="payment_date" class="form-label">Payment Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('payment_date') is-invalid @enderror" 
                                       id="payment_date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required>
                                @error('payment_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Bill Details Section -->
                            <div class="col-12">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title text-primary"><i class="bi bi-receipt"></i> Bill Details</h6>
                                        <div id="billDetailsSection">
                                            <p class="text-muted">Please select a month to view bill details</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- House Rent -->
                            <div class="col-md-6">
                                <label for="house_rent" class="form-label">House Rent <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('house_rent') is-invalid @enderror" 
                                       id="house_rent" name="house_rent" value="{{ old('house_rent', 0) }}" required readonly>
                                @error('house_rent')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Electric Bill -->
                            <div class="col-md-6">
                                <label for="electric_bill" class="form-label">Electric Bill <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('electric_bill') is-invalid @enderror" 
                                       id="electric_bill" name="electric_bill" value="{{ old('electric_bill', 0) }}" required readonly>
                                @error('electric_bill')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Water Bill -->
                            <div class="col-md-6">
                                <label for="water_bill" class="form-label">Water Bill <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('water_bill') is-invalid @enderror" 
                                       id="water_bill" name="water_bill" value="{{ old('water_bill', 0) }}" required readonly>
                                @error('water_bill')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Gas Bill -->
                            <div class="col-md-6">
                                <label for="gas_bill" class="form-label">Gas Bill</label>
                                <input type="number" step="0.01" class="form-control @error('gas_bill') is-invalid @enderror" 
                                       id="gas_bill" name="gas_bill" value="{{ old('gas_bill', 0) }}">
                                @error('gas_bill')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Others -->
                            <div class="col-md-6">
                                <label for="others" class="form-label">Others</label>
                                <input type="number" step="0.01" class="form-control @error('others') is-invalid @enderror" 
                                       id="others" name="others" value="{{ old('others', 0) }}">
                                @error('others')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Payment Method -->
                            <div class="col-md-6">
                                <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                                <select class="form-select @error('payment_method') is-invalid @enderror" 
                                        id="payment_method" name="payment_method" required>
                                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>Bank Transfer</option>
                                    <option value="online" {{ old('payment_method') == 'online' ? 'selected' : '' }}>Online Payment</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Transaction Reference -->
                            <div class="col-md-12">
                                <label for="transaction_reference" class="form-label">Transaction Reference</label>
                                <input type="text" class="form-control @error('transaction_reference') is-invalid @enderror" 
                                       id="transaction_reference" name="transaction_reference" 
                                       value="{{ old('transaction_reference') }}" placeholder="Enter receipt/transaction number">
                                @error('transaction_reference')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Total Amount -->
                            <div class="col-12">
                                <div class="alert alert-success">
                                    <h5 class="mb-0">
                                        <i class="bi bi-calculator"></i> Total Amount: 
                                        <strong><span id="total_amount_display">0.00</span> BDT</strong>
                                    </h5>
                                </div>
                                <input type="hidden" id="total_amount" name="total_amount" value="{{ old('total_amount', 0) }}">
                            </div>

                            <!-- Available Balance Info -->
                            @php
                                $currentBalance = $tenant->getCurrentBalance();
                            @endphp
                            @if($currentBalance > 0)
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1"><i class="bi bi-wallet2"></i> Available Balance</h6>
                                            <p class="mb-0"><strong>{{ number_format($currentBalance, 2) }} BDT</strong></p>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="use_balance" name="use_balance" value="1">
                                            <label class="form-check-label" for="use_balance">
                                                Use balance for this payment
                                            </label>
                                        </div>
                                    </div>
                                    <div id="balance_usage_info" style="display: none;" class="mt-2 pt-2 border-top">
                                        <p class="mb-1">Amount Due: <strong><span id="amount_due_display">0.00</span> BDT</strong></p>
                                        <p class="mb-0">Balance Used: <strong><span id="balance_used_display">0.00</span> BDT</strong></p>
                                    </div>
                                </div>
                                <input type="hidden" id="balance_used" name="balance_used" value="0">
                            </div>
                            @endif

                            <!-- Payment Amount -->
                            <div class="col-12">
                                <label for="payment_amount" class="form-label">Payment Amount <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('payment_amount') is-invalid @enderror" 
                                       id="payment_amount" name="payment_amount" value="{{ old('payment_amount', 0) }}" required min="0">
                                <small class="text-muted">Enter the amount being paid. If more than due, excess will be added to balance.</small>
                                @error('payment_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Note -->
                            <div class="col-12">
                                <label for="note" class="form-label">Note</label>
                                <textarea class="form-control @error('note') is-invalid @enderror" 
                                          id="note" name="note" rows="3" placeholder="Enter any additional notes">{{ old('note') }}</textarea>
                                @error('note')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit Buttons -->
                            <div class="col-12">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i> Process Payment
                                </button>
                                <a href="{{ route('tenants.show', $tenant->id) }}" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i> Cancel
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const monthSelect = document.getElementById('month');
        const tenantId = {{ $tenant->id }};
        const currentBalance = {{ $tenant->getCurrentBalance() }};
        const useBalanceCheckbox = document.getElementById('use_balance');
        const paymentAmountInput = document.getElementById('payment_amount');
        
        // Calculate total when any bill input changes
        const billInputs = ['house_rent', 'electric_bill', 'water_bill', 'gas_bill', 'others'];
        billInputs.forEach(inputId => {
            document.getElementById(inputId).addEventListener('input', calculateTotal);
        });
        
        // Handle balance usage
        if (useBalanceCheckbox) {
            useBalanceCheckbox.addEventListener('change', updateBalanceUsage);
        }
        
        if (paymentAmountInput) {
            paymentAmountInput.addEventListener('input', validatePayment);
        }
        
        // Fetch bill details when month is selected
        monthSelect.addEventListener('change', function() {
            const month = this.value;
            if (!month) return;
            
            fetch('{{ route("transactions.get-bill-details") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    tenant_id: tenantId,
                    month: month
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('house_rent').value = data.house_rent || 0;
                    document.getElementById('electric_bill').value = data.electric_bill || 0;
                    document.getElementById('water_bill').value = data.water_bill || 0;
                    document.getElementById('gas_bill').value = data.gas_bill || 0;
                    
                    // Update bill details display
                    const billDetailsHtml = `
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>House Rent:</strong> ${parseFloat(data.house_rent || 0).toFixed(2)} BDT</p>
                                <p class="mb-1"><strong>Electric Bill:</strong> ${parseFloat(data.electric_bill || 0).toFixed(2)} BDT</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Water Bill:</strong> ${parseFloat(data.water_bill || 0).toFixed(2)} BDT</p>
                                <p class="mb-1"><strong>Gas Bill:</strong> ${parseFloat(data.gas_bill || 0).toFixed(2)} BDT</p>
                            </div>
                        </div>
                    `;
                    document.getElementById('billDetailsSection').innerHTML = billDetailsHtml;
                    
                    calculateTotal();
                } else {
                    alert('Failed to load bill details: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while fetching bill details');
            });
        });
        
        function calculateTotal() {
            let total = 0;
            billInputs.forEach(inputId => {
                const value = parseFloat(document.getElementById(inputId).value) || 0;
                total += value;
            });
            
            document.getElementById('total_amount_display').textContent = total.toFixed(2);
            document.getElementById('total_amount').value = total.toFixed(2);
            
            updateBalanceUsage();
        }
        
        function updateBalanceUsage() {
            const totalAmount = parseFloat(document.getElementById('total_amount').value) || 0;
            const useBalance = useBalanceCheckbox && useBalanceCheckbox.checked;
            const balanceUsageInfo = document.getElementById('balance_usage_info');
            
            if (useBalance && balanceUsageInfo) {
                balanceUsageInfo.style.display = 'block';
                
                const balanceToUse = Math.min(currentBalance, totalAmount);
                const amountDue = Math.max(0, totalAmount - balanceToUse);
                
                document.getElementById('balance_used').value = balanceToUse.toFixed(2);
                document.getElementById('balance_used_display').textContent = balanceToUse.toFixed(2);
                document.getElementById('amount_due_display').textContent = amountDue.toFixed(2);
                
                // Set payment amount to amount due
                paymentAmountInput.value = amountDue.toFixed(2);
                paymentAmountInput.setAttribute('min', amountDue.toFixed(2));
            } else {
                if (balanceUsageInfo) {
                    balanceUsageInfo.style.display = 'none';
                }
                if (document.getElementById('balance_used')) {
                    document.getElementById('balance_used').value = '0';
                }
                // Set payment amount to total amount
                paymentAmountInput.value = totalAmount.toFixed(2);
                paymentAmountInput.setAttribute('min', totalAmount.toFixed(2));
            }
        }
        
        function validatePayment() {
            const totalAmount = parseFloat(document.getElementById('total_amount').value) || 0;
            const paymentAmount = parseFloat(paymentAmountInput.value) || 0;
            const useBalance = useBalanceCheckbox && useBalanceCheckbox.checked;
            
            let minRequired = totalAmount;
            if (useBalance) {
                const balanceToUse = Math.min(currentBalance, totalAmount);
                minRequired = Math.max(0, totalAmount - balanceToUse);
            }
            
            if (paymentAmount < minRequired) {
                paymentAmountInput.setCustomValidity(`Payment amount must be at least ${minRequired.toFixed(2)} BDT (full payment required)`);
            } else {
                paymentAmountInput.setCustomValidity('');
                
                // Show overpayment notification
                if (paymentAmount > minRequired) {
                    const excess = paymentAmount - minRequired;
                    console.log(`Excess payment: ${excess.toFixed(2)} BDT will be added to balance`);
                }
            }
        }
        
        // Initial calculation
        calculateTotal();
    });
</script>

@endsection
