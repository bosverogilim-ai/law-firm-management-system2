<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\InvoiceNotification;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Matter;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with('client')->latest();
        if ($s = $request->get('status')) {
            $query->where('status', $s);
        }
        return view('admin.invoices.index', [
            'invoices' => $query->paginate(15)->withQueryString(),
            'totals'   => [
                'billed'      => Invoice::sum('total'),
                'collected'   => Invoice::sum('amount_paid'),
                'outstanding' => Invoice::sum('total') - Invoice::sum('amount_paid'),
            ],
        ]);
    }

    public function create()
    {
        return view('admin.invoices.form', [
            'invoice' => new Invoice,
            'clients' => Client::pluck('name', 'id'),
            'matters' => Matter::pluck('title', 'id'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id'          => 'required|exists:clients,id',
            'matter_id'          => 'nullable|exists:matters,id',
            'issue_date'         => 'required|date',
            'due_date'           => 'nullable|date',
            'tax'                => 'nullable|numeric',
            'discount'           => 'nullable|numeric',
            'notes'              => 'nullable|string',
            'items'              => 'required|array|min:1',
            'items.*.description'=> 'required|string',
            'items.*.quantity'   => 'required|numeric',
            'items.*.unit_price' => 'required|numeric',
        ]);

        $invoice = DB::transaction(function () use ($data, $request) {
            $subtotal = collect($data['items'])->sum(fn ($i) => $i['quantity'] * $i['unit_price']);
            $tax = $data['tax'] ?? 0;
            $discount = $data['discount'] ?? 0;

            $invoice = Invoice::create([
                'invoice_number' => 'INV-' . now()->year . '-' . str_pad((string) (Invoice::whereYear('created_at', now()->year)->count() + 1), 3, '0', STR_PAD_LEFT),
                'client_id'  => $data['client_id'],
                'matter_id'  => $data['matter_id'] ?? null,
                'issue_date' => $data['issue_date'],
                'due_date'   => $data['due_date'] ?? null,
                'subtotal'   => $subtotal,
                'tax'        => $tax,
                'discount'   => $discount,
                'total'      => $subtotal + $tax - $discount,
                'status'     => 'sent',
                'notes'      => $data['notes'] ?? null,
                'created_by' => $request->user()->id,
            ]);
            foreach ($data['items'] as $item) {
                $invoice->items()->create([
                    'description' => $item['description'],
                    'quantity'    => $item['quantity'],
                    'unit_price'  => $item['unit_price'],
                    'amount'      => $item['quantity'] * $item['unit_price'],
                ]);
            }
            return $invoice;
        });

        return redirect()->route('admin.invoices.show', $invoice)->with('success', 'Invoice created.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('client', 'matter', 'items', 'payments');
        return view('admin.invoices.show', compact('invoice'));
    }

    public function print(Invoice $invoice)
    {
        $invoice->load('client', 'matter', 'items');
        return view('admin.invoices.print', compact('invoice'));
    }

    public function email(Invoice $invoice)
    {
        $to = $invoice->client?->email;
        if (! $to) {
            return back()->with('error', 'This client has no email address on file.');
        }
        try {
            Mail::to($to)->send(new InvoiceNotification($invoice));
            if ($invoice->status === 'draft') {
                $invoice->update(['status' => 'sent']);
            }
            return back()->with('success', "Invoice emailed to {$to}.");
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Could not send the invoice email.');
        }
    }

    public function recordPayment(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'amount'  => 'required|numeric|min:0.01',
            'paid_on' => 'required|date',
            'method'  => 'required|string',
            'reference' => 'nullable|string',
        ]);
        Payment::create([
            'payment_ref' => 'PAY-' . now()->year . '-' . str_pad((string) (Payment::count() + 1), 3, '0', STR_PAD_LEFT),
            'invoice_id'  => $invoice->id,
            'client_id'   => $invoice->client_id,
            'amount'      => $data['amount'],
            'paid_on'     => $data['paid_on'],
            'method'      => $data['method'],
            'reference'   => $data['reference'] ?? null,
            'recorded_by' => $request->user()->id,
        ]);
        $invoice->increment('amount_paid', $data['amount']);
        $invoice->update(['status' => $invoice->amount_paid >= $invoice->total ? 'paid' : 'partial']);

        return back()->with('success', 'Payment recorded.');
    }
}
