<?php

namespace App\Filament\Pages\Reports;

use App\Enums\AccountType;
use App\Models\Account;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use UnitEnum;

class TrialBalance extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static string|UnitEnum|null $navigationGroup = 'Reports';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'Trial Balance';

    protected string $view = 'filament.pages.reports.trial-balance';

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $reportData = [];

    public float $totalDebit = 0;
    public float $totalCredit = 0;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('view_financial_reports') ?? false;
    }

    public function mount(): void
    {
        $this->generateReport();
    }

    public function generateReport(): void
    {
        $companyId = filament()->getTenant()->id;

        // 1. Get all accounts for this company
        $accounts = Account::where('company_id', $companyId)
            ->orderBy('code')
            ->get();

        // 2. Calculate Balances
        $balances = DB::table('journal_entry_items')
            ->join('accounts', 'journal_entry_items.account_id', '=', 'accounts.id')
            ->where('accounts.company_id', $companyId)
            ->select(
                'account_id',
                DB::raw('SUM(debit) as total_debit'),
                DB::raw('SUM(credit) as total_credit')
            )
            ->groupBy('account_id')
            ->get()
            ->keyBy('account_id');

        // 3. Process and convert to array
        $this->reportData = $accounts->map(function ($account) use ($balances) {
            $balanceData = $balances->get($account->id);

            $debit = $balanceData ? $balanceData->total_debit : 0;
            $credit = $balanceData ? $balanceData->total_credit : 0;

            $isDebitNormal = in_array($account->type, [AccountType::Asset, AccountType::Expense]);

            $netDebit = 0;
            $netCredit = 0;

            if ($isDebitNormal) {
                $net = $debit - $credit;
                if ($net >= 0) $netDebit = $net;
                else $netCredit = abs($net);
            } else {
                $net = $credit - $debit;
                if ($net >= 0) $netCredit = $net;
                else $netDebit = abs($net);
            }

            return [
                'code' => $account->code,
                'name' => $account->name,
                'type' => $account->type->getLabel(),
                'debit' => (float) $netDebit,
                'credit' => (float) $netCredit,
            ];
        })
            ->filter(function ($row) {
                // Optional: Hide accounts with zero balance
                return $row['debit'] > 0 || $row['credit'] > 0;
            })
            ->values() // Reset array keys
            ->all();   // FIXED: Convert Collection to Array to match property type

        // Calculate totals from the array
        $this->totalDebit = collect($this->reportData)->sum('debit');
        $this->totalCredit = collect($this->reportData)->sum('credit');
    }
}
