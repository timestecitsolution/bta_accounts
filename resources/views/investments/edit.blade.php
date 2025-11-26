@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Edit Investment</h3>
    <form action="{{ route('investments.update', $investment->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group mb-2">
            <label>Date</label>
            <input type="date" name="date" value="{{ $investment->date }}" class="form-control" required>
        </div>
        <div class="form-group mb-2">
            <label>Investment Name</label>
            <input type="text" name="investment_name" value="{{ $investment->investment_name }}" class="form-control" required>
        </div>
        <div class="form-group mb-2">
            <label>Amount</label>
            <input type="number" name="amount" value="{{ $investment->amount }}" step="0.01" class="form-control" required>
        </div>
        <div class="form-group mb-2">
            <label>Type</label>
            <select name="type" class="form-control" required>
                <option value="Dr" @selected($investment->type=='Dr')>Debit (Dr)</option>
                <option value="Cr" @selected($investment->type=='Cr')>Credit (Cr)</option>
            </select>
        </div>
        <div class="form-group mb-2">
            <label>Payment Method</label>
            <select name="payment_method" class="form-control" required>
                <option value="cash" @selected($investment->payment_method=='cash')>Cash</option>
                <option value="bank" @selected($investment->payment_method=='bank')>Bank</option>
            </select>
        </div>
        <div class="form-group mb-2">
            <label>Bank ID (if bank)</label>
            <input type="number" name="bank_id" value="{{ $investment->bank_id }}" class="form-control">
        </div>
        <div class="form-group mb-2">
            <label>Note</label>
            <textarea name="note" class="form-control">{{ $investment->note }}</textarea>
        </div>
        <button class="btn btn-success mt-2">Update</button>
    </form>
</div>
@endsection
