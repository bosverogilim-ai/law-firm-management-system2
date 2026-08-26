@extends('layouts.admin')
@section('title', 'New Invoice')
@section('heading', 'New Invoice')

@section('content')
<div class="page-head"><h1>New Invoice</h1><a href="{{ route('admin.invoices.index') }}" class="btn btn-light"><i class="ti-arrow-left"></i> Back</a></div>
<div class="panel"><div class="panel-body">
<form method="POST" action="{{ route('admin.invoices.store') }}">
    @csrf
    <div class="form-grid">
        <div class="form-row"><label>Client *</label><select name="client_id" required><option value="">—</option>@foreach($clients as $id=>$n)<option value="{{ $id }}">{{ $n }}</option>@endforeach</select></div>
        <div class="form-row"><label>Matter</label><select name="matter_id"><option value="">—</option>@foreach($matters as $id=>$t)<option value="{{ $id }}">{{ $t }}</option>@endforeach</select></div>
        <div class="form-row"><label>Issue Date *</label><input type="date" name="issue_date" value="{{ date('Y-m-d') }}" required></div>
        <div class="form-row"><label>Due Date</label><input type="date" name="due_date" value="{{ date('Y-m-d', strtotime('+14 days')) }}"></div>
    </div>

    <h3 style="margin:18px 0 10px">Line Items</h3>
    <table class="table" id="items">
        <thead><tr><th>Description</th><th style="width:110px">Qty</th><th style="width:140px">Unit Price</th><th style="width:50px"></th></tr></thead>
        <tbody>
            <tr>
                <td><input type="text" name="items[0][description]" required></td>
                <td><input type="number" step="0.01" name="items[0][quantity]" value="1" class="qty"></td>
                <td><input type="number" step="0.01" name="items[0][unit_price]" value="0" class="price"></td>
                <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()"><i class="ti-trash"></i></button></td>
            </tr>
        </tbody>
    </table>
    <button type="button" class="btn btn-light btn-sm" onclick="addItem()"><i class="ti-plus"></i> Add Item</button>

    <div class="form-grid" style="margin-top:18px">
        <div class="form-row"><label>Tax</label><input type="number" step="0.01" name="tax" value="0"></div>
        <div class="form-row"><label>Discount</label><input type="number" step="0.01" name="discount" value="0"></div>
    </div>
    <div class="form-row"><label>Notes</label><textarea name="notes"></textarea></div>
    <button class="btn btn-primary"><i class="ti-check"></i> Create Invoice</button>
</form>
</div></div>

@push('scripts')
<script>
let idx = 1;
function addItem(){
    const tb = document.querySelector('#items tbody');
    const tr = document.createElement('tr');
    tr.innerHTML = `<td><input type="text" name="items[${idx}][description]" required></td>
        <td><input type="number" step="0.01" name="items[${idx}][quantity]" value="1"></td>
        <td><input type="number" step="0.01" name="items[${idx}][unit_price]" value="0"></td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()"><i class="ti-trash"></i></button></td>`;
    tb.appendChild(tr); idx++;
}
</script>
@endpush
@endsection
