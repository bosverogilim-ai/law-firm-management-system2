<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Matter;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->date('from') ?? now()->subYear();
        $to = $request->date('to') ?? now();

        $data = [
            'from' => $from, 'to' => $to,
            'cases' => [
                'total'  => Matter::whereBetween('created_at', [$from, $to])->count(),
                'byStatus' => Matter::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status'),
            ],
            'finance' => [
                'billed'    => Invoice::whereBetween('issue_date', [$from, $to])->sum('total'),
                'collected' => Payment::whereBetween('paid_on', [$from, $to])->sum('amount'),
                'expenses'  => Expense::whereBetween('expense_date', [$from, $to])->sum('amount'),
            ],
            'lawyers' => User::whereHas('role', fn ($q) => $q->where('name', 'lawyer'))
                ->withCount('ledMatters')->get(),
        ];

        return view('admin.reports.index', $data);
    }

    public function exportCases(): StreamedResponse
    {
        $rows = Matter::with('client', 'practiceArea', 'leadLawyer')->get();
        return $this->csv('cases-report.csv', ['Ref', 'Title', 'Client', 'Practice Area', 'Lead Lawyer', 'Status', 'Priority', 'Opened'],
            $rows->map(fn ($m) => [
                $m->matter_ref, $m->title, $m->client?->name, $m->practiceArea?->title,
                $m->leadLawyer?->name, $m->status, $m->priority, optional($m->opened_date)->format('Y-m-d'),
            ]));
    }

    public function exportFinance(): StreamedResponse
    {
        $rows = Invoice::with('client')->get();
        return $this->csv('finance-report.csv', ['Invoice', 'Client', 'Issue Date', 'Total', 'Paid', 'Balance', 'Status'],
            $rows->map(fn ($i) => [
                $i->invoice_number, $i->client?->name, optional($i->issue_date)->format('Y-m-d'),
                $i->total, $i->amount_paid, $i->total - $i->amount_paid, $i->status,
            ]));
    }

    protected function csv(string $filename, array $headings, $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headings, $rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headings);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
