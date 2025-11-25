<?php

namespace App\Services;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use Illuminate\Support\Facades\DB;

class AccountingService
{
    public function createSalesJournal(SalesOrder $order)
    {
        // 1. Get Company Accounts based on standard codes seeded
        // 1200: Accounts Receivable (Asset)
        // 4100: Sales Revenue (Revenue)
        // 5100: Cost of Goods Sold (Expense)
        // 1300: Inventory Asset (Asset)

        $companyId = $order->company_id;

        $receivable = Account::where('company_id', $companyId)->where('code', '1200')->first();
        $revenue    = Account::where('company_id', $companyId)->where('code', '4100')->first();
        $cogs       = Account::where('company_id', $companyId)->where('code', '5100')->first();
        $inventory  = Account::where('company_id', $companyId)->where('code', '1300')->first();

        // Safety check: If accounts don't exist (e.g. seeding failed), skip accounting to prevent crash
        if (!$receivable || !$revenue || !$cogs || !$inventory) {
            return;
        }

        // 2. Calculate Financials
        $salesTotal = $order->grand_total;

        // Calculate total cost based on the snapshot stored in order items
        $costTotal = $order->items->sum(fn($item) => $item->quantity * $item->cost_price);

        // 3. Create Journal Entry 1: Revenue Recognition
        // Debit: Accounts Receivable (Customer owes us)
        // Credit: Sales Revenue (We made money)
        $jeRevenue = JournalEntry::create([
            'company_id' => $companyId,
            'date' => now(),
            'description' => 'Sales Revenue - Order #' . $order->reference_number,
            'reference_type' => SalesOrder::class,
            'reference_id' => $order->id,
            'total_amount' => $salesTotal,
        ]);

        JournalEntryItem::create([
            'journal_entry_id' => $jeRevenue->id,
            'account_id' => $receivable->id,
            'debit' => $salesTotal,
            'credit' => 0,
        ]);

        JournalEntryItem::create([
            'journal_entry_id' => $jeRevenue->id,
            'account_id' => $revenue->id,
            'debit' => 0,
            'credit' => $salesTotal,
        ]);

        // 4. Create Journal Entry 2: Cost of Goods Sold (Expense)
        // Debit: COGS (Expense increases)
        // Credit: Inventory (Asset decreases)
        if ($costTotal > 0) {
            $jeCost = JournalEntry::create([
                'company_id' => $companyId,
                'date' => now(),
                'description' => 'Cost of Goods Sold - Order #' . $order->reference_number,
                'reference_type' => SalesOrder::class,
                'reference_id' => $order->id,
                'total_amount' => $costTotal,
            ]);

            JournalEntryItem::create([
                'journal_entry_id' => $jeCost->id,
                'account_id' => $cogs->id,
                'debit' => $costTotal,
                'credit' => 0,
            ]);

            JournalEntryItem::create([
                'journal_entry_id' => $jeCost->id,
                'account_id' => $inventory->id,
                'debit' => 0,
                'credit' => $costTotal,
            ]);
        }
    }

    public function createPurchaseJournal(PurchaseOrder $order)
    {
        $companyId = $order->company_id;

        // 1300: Inventory Asset
        // 2100: Accounts Payable
        $inventory = Account::where('company_id', $companyId)->where('code', '1300')->first();
        $payable   = Account::where('company_id', $companyId)->where('code', '2100')->first();

        if (!$inventory || !$payable) return;

        $total = $order->total_amount;

        // Create Journal Entry: Inventory Acquisition
        // Debit: Inventory (Asset Increases)
        // Credit: Accounts Payable (Liability Increases)
        $je = JournalEntry::create([
            'company_id' => $companyId,
            'date' => now(),
            'description' => 'Inventory Received - PO #' . $order->reference_number,
            'reference_type' => PurchaseOrder::class,
            'reference_id' => $order->id,
            'total_amount' => $total,
        ]);

        JournalEntryItem::create([
            'journal_entry_id' => $je->id,
            'account_id' => $inventory->id,
            'debit' => $total,
            'credit' => 0,
        ]);

        JournalEntryItem::create([
            'journal_entry_id' => $je->id,
            'account_id' => $payable->id,
            'debit' => 0,
            'credit' => $total,
        ]);
    }
}
