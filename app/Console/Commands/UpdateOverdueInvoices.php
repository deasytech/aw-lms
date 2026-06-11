<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class UpdateOverdueInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoices:update-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update invoice status to overdue for invoices past their due date';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for overdue invoices...');

        // Find invoices that are past due but not yet marked as overdue
        $overdueInvoices = Invoice::where('status', '!=', 'overdue')
            ->where('status', '!=', 'paid')
            ->where('status', '!=', 'cancelled')
            ->where('due_date', '<', now())
            ->get();

        $count = $overdueInvoices->count();

        if ($count > 0) {
            $this->info("Found {$count} invoices that are overdue.");

            foreach ($overdueInvoices as $invoice) {
                $oldStatus = $invoice->status;
                $invoice->update(['status' => 'overdue']);

                Log::info("Invoice {$invoice->invoice_number} status updated from '{$oldStatus}' to 'overdue'");
                $this->line("Updated invoice {$invoice->invoice_number} to overdue status.");
            }

            $this->info("Successfully updated {$count} invoices to overdue status.");
        } else {
            $this->info('No overdue invoices found.');
        }

        return Command::SUCCESS;
    }
}
