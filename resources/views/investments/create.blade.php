@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Add Investment</h3>
    <form action="{{ route('investments.store') }}" method="POST">
        @csrf
        <div class="form-group mb-2">
            <label>Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>
        <div class="form-group mb-2">
            <label>Investment Name</label>
            <input type="text" name="investment_name" class="form-control" required>
        </div>
        <div class="form-group mb-2">
            <label>Amount</label>
            <input type="number" name="amount" step="0.01" class="form-control" required>
        </div>
        <div class="form-group mb-2">
            <label>Type</label>
            <select name="type" class="form-control" required>
                <option value="Dr">Debit (Dr)</option>
                <option value="Cr">Credit (Cr)</option>
            </select>
        </div>
        <div class="form-group mb-2">
            <label>Payment Method</label>
            <select name="payment_method" class="form-control" required>
                <option value="cash">Cash</option>
                <option value="bank">Bank</option>
            </select>
        </div>
        <div class="form-group mb-2">
            <label>Bank ID (if bank)</label>
            <input type="number" name="bank_id" class="form-control">
        </div>
        <div class="form-group mb-2">
            <label>Note</label>
            <textarea name="note" class="form-control"></textarea>
        </div>
        <button class="btn btn-success mt-2">Save</button>
    </form>
</div>
@endsection
