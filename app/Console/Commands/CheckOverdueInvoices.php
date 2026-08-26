<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Services\WorkflowEngine;
use Illuminate\Console\Command;

class CheckOverdueInvoices extends Command
{
    protected $signature = 'workflows:check-overdue';

    protected $description = 'Mark past-due invoices as overdue and fire the invoice.overdue workflow';

    public function handle(): int
    {
        $invoices = Invoice::whereNotIn('status', ['paid', 'cancelled', 'overdue'])
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now())
            ->get();

        foreach ($invoices as $invoice) {
            $invoice->update(['status' => 'overdue']);
            WorkflowEngine::fire('invoice.overdue', $invoice);
        }

        $this->info("Processed {$invoices->count()} overdue invoice(s).");

        return self::SUCCESS;
    }
}
