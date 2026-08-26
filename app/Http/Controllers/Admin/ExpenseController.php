<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;
use App\Models\Expense;
use App\Models\Matter;
use App\Support\PrivateFiles;
use App\Support\Uploads;
use Illuminate\Http\Request;

class ExpenseController extends CrudController
{
    protected string $model = Expense::class;
    protected string $route = 'expenses';
    protected string $singular = 'Expense';
    protected string $plural = 'Expenses';

    protected function columns(): array
    {
        return [
            ['field' => 'title', 'label' => 'Title'],
            ['field' => 'category', 'label' => 'Category'],
            ['field' => 'amount', 'label' => 'Amount'],
            ['field' => 'expense_date', 'label' => 'Date'],
            ['field' => 'status', 'label' => 'Status'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:200'],
            ['name' => 'category', 'label' => 'Category', 'type' => 'text'],
            ['name' => 'amount', 'label' => 'Amount', 'type' => 'number', 'rules' => 'required|numeric'],
            ['name' => 'expense_date', 'label' => 'Date', 'type' => 'date', 'rules' => 'required|date'],
            ['name' => 'vendor', 'label' => 'Vendor', 'type' => 'text'],
            ['name' => 'branch_id', 'label' => 'Branch', 'type' => 'select', 'options' => Branch::pluck('name', 'id')->toArray()],
            ['name' => 'matter_id', 'label' => 'Related Matter', 'type' => 'select', 'options' => Matter::pluck('title', 'id')->toArray()],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected']],
            ['name' => 'receipt', 'label' => 'Receipt', 'type' => 'file', 'rules' => Uploads::documentRules(5120)],
            ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea'],
        ];
    }

    protected function handleFiles(Request $request, array $data, $record = null): array
    {
        if ($request->hasFile('receipt')) {
            $data['receipt_path'] = PrivateFiles::store($request->file('receipt'), 'uploads/expenses');
        }
        unset($data['receipt']);
        if (! ($record)) {
            $data['recorded_by'] = $request->user()->id;
        }
        return $data;
    }
}
