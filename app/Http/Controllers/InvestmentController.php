<?php

namespace App\Http\Controllers;

use App\DataTables\InvestmentDataTable;
use App\Models\Investment;
use App\Models\BankTransaction;
use App\Models\Payment;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvestmentController extends AccountBaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->pageTitle = 'Investments';
    }

    public function index(InvestmentDataTable $dataTable)
    {
        $this->pageTitle = 'All Investments';
        return $dataTable->render('investments.index', $this->data);
    }

    public function create()
    {
        $this->pageTitle = 'Add Investment';
        $this->banks = BankAccount::all();
        return view('investments.create', $this->data);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'investment_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'transaction_type' => 'required|in:dr,cr',
            'bank_id' => 'nullable|integer',
            'note' => 'nullable|string',
        ]);

        DB::transaction(function () use ($data) {
            $investment = Investment::create($data);

            Payment::create([
                'type' => 'investment',
                'reference_id' => $investment->id,
                'amount' => $data['amount'],
                'transaction_type' => $data['transaction_type'],
                'bank_id' => $data['bank_id'] ?? null,
            ]);

            BankTransaction::create([
                'bank_id' => $data['bank_id'] ?? null,
                'amount' => $data['amount'],
                'transaction_type' => $data['transaction_type'],
                'description' => 'Investment: '.$data['investment_name'],
            ]);
        });

        return redirect()->route('investments.index')->with('success', 'Investment created successfully.');
    }

    public function edit(Investment $investment)
    {
        $this->pageTitle = 'Edit Investment';
        $this->banks = Bank::all();
        $this->investment = $investment;
        return view('investments.edit', $this->data);
    }

    public function update(Request $request, Investment $investment)
    {
        $data = $request->validate([
            'investment_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'transaction_type' => 'required|in:dr,cr',
            'bank_id' => 'nullable|integer',
            'note' => 'nullable|string',
        ]);

        $investment->update($data);

        return redirect()->route('investments.index')->with('success', 'Investment updated successfully.');
    }

    public function destroy(Investment $investment)
    {
        $investment->delete();
        return redirect()->route('investments.index')->with('success', 'Investment deleted successfully.');
    }
}
