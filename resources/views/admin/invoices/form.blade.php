@extends('admin.layout', [
    'heading' => $invoice->exists ? 'Edit Invoice '.$invoice->invoice_number : 'New Invoice',
    'title' => $invoice->exists ? 'Edit Invoice' : 'New Invoice',
])

@php
    $existingItems = old('items');
    if (! is_array($existingItems)) {
        $existingItems = $invoice->exists && $invoice->items->isNotEmpty()
            ? $invoice->items->map(fn ($item) => [
                'description' => $item->description,
                'service_type' => $item->service_type ?? 'Service',
                'sac_code' => $item->sac_code ?? '',
                'quantity' => (string) $item->quantity,
                'unit_price' => (string) $item->unit_price,
            ])->all()
            : [
                ['description' => '', 'service_type' => 'Service', 'sac_code' => '', 'quantity' => '1', 'unit_price' => '0'],
            ];
    }

    $existingPayments = old('payments');
    if (! is_array($existingPayments)) {
        $existingPayments = $invoice->exists && $invoice->payments->isNotEmpty()
            ? $invoice->payments->map(fn ($payment) => [
                'payment_date' => $payment->payment_date?->format('Y-m-d') ?? now()->toDateString(),
                'payment_method' => $payment->payment_method,
                'reference_number' => $payment->reference_number ?? '',
                'amount' => (string) $payment->amount,
                'notes' => $payment->notes ?? '',
            ])->all()
            : [];
    }

    $gstRegisteredValue = old('gst_registered', $invoice->gst_registered === false ? '0' : '1');
    $tdsRequiredValue = old('tds_required', $invoice->tds_required ? '1' : '0');
@endphp

@section('content')
<p class="invoice-subtitle">Manage your business operations efficiently</p>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <div>
            <h2>{{ $invoice->exists ? 'Edit Invoice '.$invoice->invoice_number : 'New Invoice' }}</h2>
            <p style="margin-top:4px; font-size:13px;">Fill customer details, line items, tax summary, and payment records.</p>
        </div>
        <a class="admin-button secondary" href="{{ route('admin.invoices') }}">Back to Invoices</a>
    </div>

    @if ($errors->any())
        <div class="admin-alert">
            Please fix the highlighted errors below before saving.
        </div>
    @endif

    <form
        class="invoice-form-sections"
        method="POST"
        action="{{ $invoice->exists ? route('admin.invoices.update', $invoice) : route('admin.invoices.store') }}"
        id="invoice-form"
    >
        @csrf
        @if ($invoice->exists)
            @method('PUT')
        @endif
        <input type="hidden" name="payments_submitted" value="1">

        {{-- Invoice & Customer Details Card --}}
        <div class="invoice-section-card">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:14px;">
                <h3 class="invoice-section-title" style="margin:0;">Customer &amp; Invoice Details</h3>
                @if (! empty($company))
                    <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; font-size:12px; color:#475569; background:#f8fafc; border:1px solid var(--line); border-radius:8px; padding:6px 10px;">
                        <span><strong>Seller:</strong> {{ $company['name'] }}</span>
                        @if (! empty($company['cin']))
                            <span>&middot; <strong>CIN:</strong> {{ $company['cin'] }}</span>
                        @endif
                        <span>&middot; <strong>Company GSTIN:</strong> {{ ! empty($company['gstin']) ? $company['gstin'] : 'Not Set' }}</span>
                        @if (auth()->user()?->hasPermission('cms.manage'))
                            <a href="{{ route('admin.settings') }}" style="color:var(--orange); font-weight:700; text-decoration:underline;">Update Global Settings</a>
                        @endif
                    </div>
                @endif
            </div>

            <div class="invoice-form-grid">
                <label>
                    Invoice #
                    <input type="text" name="invoice_number" value="{{ old('invoice_number', $invoice->invoice_number) }}" required>
                    @error('invoice_number') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Status
                    <select name="status" id="invoice-status">
                        @foreach (\App\Models\Invoice::STATUSES as $statusOption)
                            <option value="{{ $statusOption }}" @selected(old('status', $invoice->status) === $statusOption)>
                                {{ $statusOption }}
                            </option>
                        @endforeach
                    </select>
                    @error('status') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Customer Name
                    <input
                        type="text"
                        name="customer_name"
                        id="customer-name-input"
                        list="customer-suggestions"
                        value="{{ old('customer_name', $invoice->customer_name) }}"
                        placeholder="e.g. Suman Chaudhary"
                        required
                    >
                    <datalist id="customer-suggestions">
                        @foreach ($customers as $customer)
                            <option value="{{ $customer['name'] }}"></option>
                        @endforeach
                    </datalist>
                    @error('customer_name') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Customer Email
                    <input type="email" name="customer_email" id="customer-email-input" value="{{ old('customer_email', $invoice->customer_email) }}" placeholder="customer@example.com">
                    @error('customer_email') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Phone
                    <input type="text" name="customer_phone" id="customer-phone-input" value="{{ old('customer_phone', $invoice->customer_phone) }}" placeholder="+91 98765 43210">
                    @error('customer_phone') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Country
                    <input type="text" name="customer_country" value="{{ old('customer_country', $invoice->customer_country ?? 'India') }}" placeholder="India">
                    @error('customer_country') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Customer GST Number (GSTIN)
                    <input type="text" name="customer_gst_number" id="customer-gst-input" value="{{ old('customer_gst_number', $invoice->customer_gst_number) }}" placeholder="e.g. 27AAACD9876A1Z5" style="text-transform:uppercase;">
                    @error('customer_gst_number') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    GST Registered
                    <select name="gst_registered" id="gst-registered-select">
                        <option value="1" @selected((string) $gstRegisteredValue === '1')>Yes</option>
                        <option value="0" @selected((string) $gstRegisteredValue === '0')>No</option>
                    </select>
                    @error('gst_registered') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Invoice Date
                    <input
                        type="date"
                        name="invoice_date"
                        value="{{ old('invoice_date', $invoice->invoice_date?->format('Y-m-d') ?? now()->toDateString()) }}"
                        required
                    >
                    @error('invoice_date') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Currency
                    <select name="currency" id="invoice-currency">
                        <option value="INR" @selected(old('currency', $invoice->currency ?? 'INR') === 'INR')>INR (₹)</option>
                        <option value="USD" @selected(old('currency', $invoice->currency) === 'USD')>USD ($)</option>
                        <option value="EUR" @selected(old('currency', $invoice->currency) === 'EUR')>EUR (€)</option>
                        <option value="GBP" @selected(old('currency', $invoice->currency) === 'GBP')>GBP (£)</option>
                    </select>
                    @error('currency') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label class="full">
                    Address
                    <textarea name="customer_address" rows="3" placeholder="Billing address">{{ old('customer_address', $invoice->customer_address) }}</textarea>
                    @error('customer_address') <span class="field-error">{{ $message }}</span> @enderror
                </label>
            </div>
        </div>

        {{-- Line Items Card --}}
        <div class="invoice-section-card">
            <h3 class="invoice-section-title">Line Items</h3>
            @error('items') <span class="field-error" style="display:block; margin-bottom:10px;">{{ $message }}</span> @enderror

            <div class="invoice-line-grid-head">
                <span>Description</span>
                <span>Service Type</span>
                <span>SAC Code</span>
                <span>Qty</span>
                <span>Unit Price</span>
                <span style="text-align:right;">Total</span>
                <span></span>
            </div>

            <div id="line-items-body">
                @foreach ($existingItems as $idx => $item)
                    <div class="invoice-line-grid-row line-item-row">
                        <input
                            type="text"
                            name="items[{{ $idx }}][description]"
                            value="{{ $item['description'] ?? '' }}"
                            placeholder="Item description"
                            required
                        >
                        <select name="items[{{ $idx }}][service_type]">
                            @foreach (\App\Models\InvoiceItem::SERVICE_TYPES as $serviceType)
                                <option value="{{ $serviceType }}" @selected(($item['service_type'] ?? 'Service') === $serviceType)>
                                    {{ $serviceType }}
                                </option>
                            @endforeach
                        </select>
                        <input
                            type="text"
                            name="items[{{ $idx }}][sac_code]"
                            value="{{ $item['sac_code'] ?? '' }}"
                            placeholder="998315"
                        >
                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            class="item-qty"
                            name="items[{{ $idx }}][quantity]"
                            value="{{ $item['quantity'] ?? '1' }}"
                            required
                        >
                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            class="item-price"
                            name="items[{{ $idx }}][unit_price]"
                            value="{{ $item['unit_price'] ?? '0' }}"
                            required
                        >
                        <div class="item-total-cell" style="text-align:right; font-weight:700; font-size:14px;">₹0.00</div>
                        <button type="button" class="remove-line-item icon-action icon-action--delete" style="color:#ef4444;" title="Remove item">✕</button>
                    </div>
                @endforeach
            </div>

            <button type="button" id="add-line-item" class="invoice-add-bar">+ Add Item</button>
        </div>

        {{-- Payment Section Card --}}
        <div class="invoice-section-card">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; flex-wrap:wrap; gap:8px;">
                <h3 class="invoice-section-title" style="margin:0;">Payment Section</h3>
                <span style="font-size:12px; color:#64748b;">Configure payment mode, bank account details, and recorded payments</span>
            </div>

            <div class="invoice-form-grid" style="margin-bottom:16px;">
                <label>
                    Payment Mode
                    <select name="payment_mode" id="payment-mode-select">
                        @foreach (\App\Models\InvoicePayment::METHODS as $method)
                            <option value="{{ $method }}" @selected(old('payment_mode', $invoice->payment_mode ?? 'Account Transfer') === $method)>
                                {{ $method }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label style="display:flex; align-items:center; gap:10px; flex-direction:row; font-weight:700; align-self:end; min-height:42px;">
                    <input
                        type="checkbox"
                        name="show_account_details"
                        id="show-account-details-toggle"
                        value="1"
                        style="width:18px; min-height:18px;"
                        @checked(old('show_account_details', $invoice->exists ? $invoice->show_account_details : true))
                    >
                    <span>Show Account Details on Invoice (Account / Bank Transfer)</span>
                </label>
            </div>

            <div id="account-details-box" class="invoice-info-card" style="margin-bottom:16px; background:#f8fafc;">
                <h3 style="margin:0 0 8px;">Account Details</h3>
                <textarea
                    name="account_details"
                    rows="5"
                    style="font-family:inherit; line-height:1.6;"
                >{{ old('account_details', $invoice->account_details ?? \App\Models\Invoice::DEFAULT_ACCOUNT_DETAILS) }}</textarea>
            </div>

            <div class="invoice-payment-grid-head" id="payment-grid-head" style="{{ count($existingPayments) === 0 ? 'display:none;' : '' }}">
                <span>Payment Date</span>
                <span>Payment Method</span>
                <span>Reference / Txn #</span>
                <span>Amount</span>
                <span>Notes</span>
                <span></span>
            </div>

            <div id="payments-body">
                @foreach ($existingPayments as $pIdx => $payment)
                    <div class="invoice-payment-grid-row payment-row">
                        <input
                            type="date"
                            name="payments[{{ $pIdx }}][payment_date]"
                            value="{{ $payment['payment_date'] ?? now()->toDateString() }}"
                        >
                        <select name="payments[{{ $pIdx }}][payment_method]">
                            @foreach (\App\Models\InvoicePayment::METHODS as $method)
                                <option value="{{ $method }}" @selected(($payment['payment_method'] ?? 'UPI') === $method)>
                                    {{ $method }}
                                </option>
                            @endforeach
                        </select>
                        <input
                            type="text"
                            name="payments[{{ $pIdx }}][reference_number]"
                            value="{{ $payment['reference_number'] ?? '' }}"
                            placeholder="UPI / UTR / Ref #"
                        >
                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            class="payment-amount-input"
                            name="payments[{{ $pIdx }}][amount]"
                            value="{{ $payment['amount'] ?? '0' }}"
                            placeholder="0.00"
                        >
                        <input
                            type="text"
                            name="payments[{{ $pIdx }}][notes]"
                            value="{{ $payment['notes'] ?? '' }}"
                            placeholder="Payment note (optional)"
                        >
                        <button type="button" class="remove-payment-row icon-action icon-action--delete" style="color:#ef4444;" title="Remove payment">✕</button>
                    </div>
                @endforeach
            </div>

            <button type="button" id="add-payment-row" class="invoice-add-bar">+ Add Payment</button>
        </div>

        {{-- Summary & Notes Card --}}
        <div class="invoice-section-card">
            <h3 class="invoice-section-title">Summary</h3>

            <div class="invoice-form-grid">
                <label>
                    GST Rate (%)
                    <input type="number" step="0.01" min="0" max="100" name="gst_rate" id="gst-rate-input" value="{{ old('gst_rate', $invoice->gst_rate ?? 18) }}">
                    @error('gst_rate') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Discount (%)
                    <input type="number" step="0.01" min="0" max="100" name="discount_rate" id="discount-rate-input" value="{{ old('discount_rate', $invoice->discount_rate ?? 0) }}">
                    @error('discount_rate') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    TDS Required
                    <select name="tds_required" id="tds-required-select">
                        <option value="0" @selected((string) $tdsRequiredValue === '0')>No</option>
                        <option value="1" @selected((string) $tdsRequiredValue === '1')>Yes</option>
                    </select>
                    @error('tds_required') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    TDS Rate (%)
                    <input type="number" step="0.01" min="0" max="100" name="tds_rate" id="tds-rate-input" value="{{ old('tds_rate', $invoice->tds_rate ?? 10) }}">
                    @error('tds_rate') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Due Date
                    <input type="date" name="due_date" value="{{ old('due_date', $invoice->due_date?->format('Y-m-d')) }}">
                    @error('due_date') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Advance Received (₹)
                    <input type="number" step="0.01" min="0" name="advance_received" id="advance-received-input" value="{{ old('advance_received', $invoice->advance_received ?? 0) }}">
                    @error('advance_received') <span class="field-error">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="invoice-summary-box">
                <div class="invoice-summary-row">
                    <span>Subtotal</span>
                    <span id="summary-subtotal">₹0.00</span>
                </div>
                <div class="invoice-summary-row" id="summary-discount-row" style="display:none;">
                    <span id="summary-discount-label">Discount (0%)</span>
                    <span id="summary-discount">-₹0.00</span>
                </div>
                <div class="invoice-summary-row">
                    <span id="summary-gst-label">GST (18%)</span>
                    <span id="summary-gst">₹0.00</span>
                </div>
                <div class="invoice-summary-row" id="summary-tds-row" style="display:none;">
                    <span id="summary-tds-label">TDS (-10%)</span>
                    <span id="summary-tds">-₹0.00</span>
                </div>
                <div class="invoice-summary-row strong">
                    <span>Total</span>
                    <span id="summary-total">₹0.00</span>
                </div>
                <div class="invoice-summary-row" id="summary-advance-row" style="display:none;">
                    <span>Advance Received</span>
                    <span id="summary-advance">-₹0.00</span>
                </div>
                <div class="invoice-summary-row" id="summary-payments-row" style="display:none;">
                    <span>Payments Recorded</span>
                    <span id="summary-payments">-₹0.00</span>
                </div>
                <div class="invoice-summary-row strong">
                    <span>Balance Due</span>
                    <span id="summary-balance">₹0.00</span>
                </div>
            </div>

            <div class="invoice-form-grid" style="margin-top:18px;">
                <label class="full">
                    Notes
                    <textarea name="notes" rows="2" placeholder="Optional customer notes">{{ old('notes', $invoice->exists ? $invoice->notes : ($invoice->notes ?? \App\Models\Invoice::DEFAULT_NOTES)) }}</textarea>
                </label>

                <label class="full">
                    Terms &amp; Conditions
                    <textarea name="terms" rows="3" placeholder="Payment terms (e.g. Due within 7 days)">{{ old('terms', $invoice->exists ? $invoice->terms : ($invoice->terms ?? \App\Models\Invoice::DEFAULT_TERMS)) }}</textarea>
                </label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="admin-button">{{ $invoice->exists ? 'Update Invoice' : 'Save Invoice' }}</button>
            <a class="admin-button secondary" href="{{ route('admin.invoices') }}">Cancel</a>
        </div>
    </form>
</section>

<script>
(() => {
    const customers = @json($customers);
    const serviceTypes = @json(\App\Models\InvoiceItem::SERVICE_TYPES);
    const paymentMethods = @json(\App\Models\InvoicePayment::METHODS);

    const itemsBody = document.getElementById('line-items-body');
    const addItemBtn = document.getElementById('add-line-item');

    const paymentsBody = document.getElementById('payments-body');
    const paymentGridHead = document.getElementById('payment-grid-head');
    const addPaymentBtn = document.getElementById('add-payment-row');

    const gstRegisteredSelect = document.getElementById('gst-registered-select');
    const gstRateInput = document.getElementById('gst-rate-input');
    const discountRateInput = document.getElementById('discount-rate-input');
    const tdsRequiredSelect = document.getElementById('tds-required-select');
    const tdsRateInput = document.getElementById('tds-rate-input');
    const advanceReceivedInput = document.getElementById('advance-received-input');
    const statusSelect = document.getElementById('invoice-status');
    const currencySelect = document.getElementById('invoice-currency');
    const paymentModeSelect = document.getElementById('payment-mode-select');
    const showAccountToggle = document.getElementById('show-account-details-toggle');
    const accountDetailsBox = document.getElementById('account-details-box');

    const customerNameInput = document.getElementById('customer-name-input');
    const customerEmailInput = document.getElementById('customer-email-input');
    const customerPhoneInput = document.getElementById('customer-phone-input');
    const customerGstInput = document.getElementById('customer-gst-input');

    const symbols = { INR: '₹', USD: '$', EUR: '€', GBP: '£' };
    let nextItemIndex = itemsBody.querySelectorAll('.line-item-row').length;
    let nextPaymentIndex = paymentsBody.querySelectorAll('.payment-row').length;

    const symbol = () => symbols[currencySelect.value] || '₹';
    const money = (val) => `${symbol()}${Number(val || 0).toFixed(2)}`;

    function syncControlStates() {
        const gstOn = gstRegisteredSelect.value === '1';
        gstRateInput.readOnly = !gstOn;
        gstRateInput.style.background = gstOn ? '#fff' : '#f1f5f9';

        const tdsOn = tdsRequiredSelect.value === '1';
        tdsRateInput.readOnly = !tdsOn;
        tdsRateInput.style.background = tdsOn ? '#fff' : '#f1f5f9';

        const isTransfer = ['Account Transfer', 'Bank Transfer'].includes(paymentModeSelect.value)
            || Array.from(paymentsBody.querySelectorAll('select[name$="[payment_method]"]'))
                .some((sel) => ['Account Transfer', 'Bank Transfer'].includes(sel.value));
        if (isTransfer) {
            showAccountToggle.checked = true;
        }
        accountDetailsBox.style.display = showAccountToggle.checked ? 'block' : 'none';
    }

    function recalculate() {
        syncControlStates();

        let subtotal = 0;
        itemsBody.querySelectorAll('.line-item-row').forEach((row) => {
            const qty = parseFloat(row.querySelector('.item-qty')?.value || '0') || 0;
            const price = parseFloat(row.querySelector('.item-price')?.value || '0') || 0;
            const lineTotal = qty * price;
            subtotal += lineTotal;
            const cell = row.querySelector('.item-total-cell');
            if (cell) cell.textContent = money(lineTotal);
        });

        const discountRate = Math.max(0, parseFloat(discountRateInput.value || '0') || 0);
        const discountAmount = (subtotal * discountRate) / 100;
        const taxable = Math.max(0, subtotal - discountAmount);

        const gstRate = gstRegisteredSelect.value === '1' ? Math.max(0, parseFloat(gstRateInput.value || '0') || 0) : 0;
        const gstAmount = (taxable * gstRate) / 100;

        const tdsOn = tdsRequiredSelect.value === '1';
        const tdsRate = tdsOn ? Math.max(0, parseFloat(tdsRateInput.value || '0') || 0) : 0;
        const tdsAmount = tdsOn ? (taxable * tdsRate) / 100 : 0;

        const total = Math.max(0, taxable + gstAmount - tdsAmount);

        let paymentsTotal = 0;
        paymentsBody.querySelectorAll('.payment-amount-input').forEach((inp) => {
            paymentsTotal += Math.max(0, parseFloat(inp.value || '0') || 0);
        });

        const advance = Math.max(0, parseFloat(advanceReceivedInput.value || '0') || 0);
        const paid = statusSelect.value === 'PAID'
            ? total
            : Math.min(total, advance + paymentsTotal);
        const balance = Math.max(0, total - paid);

        document.getElementById('summary-subtotal').textContent = money(subtotal);

        const discountRow = document.getElementById('summary-discount-row');
        discountRow.style.display = discountAmount > 0 ? 'flex' : 'none';
        document.getElementById('summary-discount-label').textContent = `Discount (${discountRate}%)`;
        document.getElementById('summary-discount').textContent = `-${money(discountAmount)}`;

        document.getElementById('summary-gst-label').textContent = `GST (${gstRate}%)`;
        document.getElementById('summary-gst').textContent = money(gstAmount);

        const tdsRow = document.getElementById('summary-tds-row');
        tdsRow.style.display = tdsOn ? 'flex' : 'none';
        document.getElementById('summary-tds-label').textContent = `TDS (-${tdsRate}%)`;
        document.getElementById('summary-tds').textContent = `-${money(tdsAmount)}`;

        document.getElementById('summary-total').textContent = money(total);

        const advRow = document.getElementById('summary-advance-row');
        advRow.style.display = advance > 0 ? 'flex' : 'none';
        document.getElementById('summary-advance').textContent = `-${money(advance)}`;

        const payRow = document.getElementById('summary-payments-row');
        payRow.style.display = paymentsTotal > 0 ? 'flex' : 'none';
        document.getElementById('summary-payments').textContent = `-${money(paymentsTotal)}`;

        document.getElementById('summary-balance').textContent = money(balance);
    }

    addItemBtn.addEventListener('click', () => {
        const idx = nextItemIndex++;
        const options = serviceTypes.map((t) => `<option value="${t}">${t}</option>`).join('');
        const row = document.createElement('div');
        row.className = 'invoice-line-grid-row line-item-row';
        row.innerHTML = `
            <input type="text" name="items[${idx}][description]" placeholder="Item description" required>
            <select name="items[${idx}][service_type]">${options}</select>
            <input type="text" name="items[${idx}][sac_code]" placeholder="998315">
            <input type="number" step="0.01" min="0.01" class="item-qty" name="items[${idx}][quantity]" value="1" required>
            <input type="number" step="0.01" min="0" class="item-price" name="items[${idx}][unit_price]" value="0" required>
            <div class="item-total-cell" style="text-align:right; font-weight:700; font-size:14px;">${money(0)}</div>
            <button type="button" class="remove-line-item icon-action icon-action--delete" style="color:#ef4444;" title="Remove item">✕</button>
        `;
        itemsBody.appendChild(row);
        recalculate();
    });

    itemsBody.addEventListener('click', (e) => {
        const removeBtn = e.target.closest('.remove-line-item');
        if (!removeBtn) return;
        const rows = itemsBody.querySelectorAll('.line-item-row');
        if (rows.length <= 1) {
            rows[0].querySelector('input[name$="[description]"]').value = '';
            rows[0].querySelector('input[name$="[sac_code]"]').value = '';
            rows[0].querySelector('.item-qty').value = '1';
            rows[0].querySelector('.item-price').value = '0';
        } else {
            removeBtn.closest('.line-item-row').remove();
        }
        recalculate();
    });

    addPaymentBtn.addEventListener('click', () => {
        const idx = nextPaymentIndex++;
        const today = new Date().toISOString().slice(0, 10);
        const methodOptions = paymentMethods.map((m) => `<option value="${m}">${m}</option>`).join('');
        const row = document.createElement('div');
        row.className = 'invoice-payment-grid-row payment-row';
        row.innerHTML = `
            <input type="date" name="payments[${idx}][payment_date]" value="${today}">
            <select name="payments[${idx}][payment_method]">${methodOptions}</select>
            <input type="text" name="payments[${idx}][reference_number]" placeholder="UPI / UTR / Ref #">
            <input type="number" step="0.01" min="0" class="payment-amount-input" name="payments[${idx}][amount]" value="0" placeholder="0.00">
            <input type="text" name="payments[${idx}][notes]" placeholder="Payment note (optional)">
            <button type="button" class="remove-payment-row icon-action icon-action--delete" style="color:#ef4444;" title="Remove payment">✕</button>
        `;
        paymentsBody.appendChild(row);
        paymentGridHead.style.display = '';
        recalculate();
    });

    paymentsBody.addEventListener('click', (e) => {
        const removeBtn = e.target.closest('.remove-payment-row');
        if (!removeBtn) return;
        removeBtn.closest('.payment-row').remove();
        if (paymentsBody.querySelectorAll('.payment-row').length === 0) {
            paymentGridHead.style.display = 'none';
        }
        recalculate();
    });

    itemsBody.addEventListener('input', recalculate);
    paymentsBody.addEventListener('input', recalculate);
    paymentsBody.addEventListener('change', recalculate);
    [gstRegisteredSelect, tdsRequiredSelect, statusSelect, currencySelect, paymentModeSelect, showAccountToggle].forEach((el) => el.addEventListener('change', recalculate));
    [gstRateInput, discountRateInput, tdsRateInput, advanceReceivedInput].forEach((el) => el.addEventListener('input', recalculate));

    customerNameInput.addEventListener('change', () => {
        const match = customers.find(c => c.name && c.name.toLowerCase() === customerNameInput.value.trim().toLowerCase());
        if (match) {
            if (!customerEmailInput.value && match.email) customerEmailInput.value = match.email;
            if (!customerPhoneInput.value && match.phone) customerPhoneInput.value = match.phone;
            if (customerGstInput && !customerGstInput.value && match.gstin) customerGstInput.value = match.gstin;
        }
    });

    recalculate();
})();
</script>
@endsection
