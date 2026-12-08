@extends('admin.layout', ['heading' => 'Vendor Directory', 'title' => 'Vendors'])

@section('content')
<p class="invoice-subtitle">Manage suppliers, contractors, GST/PAN compliance details, and payable terms</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if ($errors->any())
    <div class="admin-alert">{{ $errors->first() }}</div>
@endif

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head"><h2>Add Vendor ({{ $nextCode }})</h2></div>
    <form method="POST" action="{{ route('admin.finance.vendors.store') }}" class="invoice-form-grid">
        @csrf
        <label>Vendor / Legal Name <input type="text" name="name" required></label>
        <label>Contact Person <input type="text" name="contact_person"></label>
        <label>Email <input type="email" name="email"></label>
        <label>Phone <input type="text" name="phone"></label>
        <label>GSTIN <input type="text" name="gst_number"></label>
        <label>PAN <input type="text" name="pan_number"></label>
        <label>Payment Terms (Days) <input type="number" name="payment_terms_days" value="15" min="0" required></label>
        <label>Address <input type="text" name="address"></label>
        <label>Bank / UPI Details <input type="text" name="bank_details"></label>
        <div style="display:flex; align-items:end;"><button type="submit" class="admin-button">Add Vendor</button></div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Code</th><th>Vendor</th><th>Contact</th><th>GSTIN / PAN</th><th>Terms</th><th>Bills</th></tr></thead>
            <tbody>
                @forelse ($vendors as $v)
                    <tr>
                        <td><code>{{ $v->vendor_code }}</code></td>
                        <td><strong>{{ $v->name }}</strong></td>
                        <td>{{ $v->contact_person ?: '-' }}<br><small style="color:#64748b;">{{ $v->email }} {{ $v->phone }}</small></td>
                        <td>{{ $v->gst_number ?: 'Unregistered' }} / {{ $v->pan_number ?: '-' }}</td>
                        <td>Net {{ $v->payment_terms_days }}d</td>
                        <td>{{ $v->expenses_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; padding:24px; color:#64748b;">No vendors added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $vendors->links() }}</div>
</section>
@endsection
