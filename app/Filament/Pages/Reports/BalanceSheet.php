<?php

namespace App\Filament\Pages\Reports;

use App\Enums\AccountType;
use App\Models\Account;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use UnitEnum;

class BalanceSheet extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static string|UnitEnum|null $navigationGroup = 'Reports';

    protected static ?int $navigationSort = 5;

    protected static ?string $title = 'Balance Sheet';

    protected string $view = 'filament.pages.reports.balance-sheet';

    public ?array $data = [];

    // Report Data
    public array $assets = [];
    public array $liabilities = [];
    public array $equity = [];

    public float $totalAssets = 0;
    public float $totalLiabilities = 0;
    public float $totalEquity = 0;
    public float $netIncome = 0; // Calculated from Rev - Exp

    public static function canAccess(): bool
    {
        return auth()->user()->can('view_financial_reports');
    }

    public function mount(): void
    {
        $this->form->fill([
            'endDate' => now()->format('Y-m-d'),
        ]);

        $this->generateReport();
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Section::make('Report Date')
                    ->schema([
                        DatePicker::make('endDate')
                            ->label('As of Date')
                            ->required()
                            ->maxDate(now()),
                    ])
                    ->columns(1)
            ])
            ->statePath('data');
    }

    public function generateReport(): void
    {
        $data = $this->form->getState();
        $companyId = filament()->getTenant()->id;
        $endDate = $data['endDate'];

        // 1. Get Account Balances "As Of" Date
        // We sum up ALL transactions from the beginning of time until the selected date.
        $balances = DB::table('journal_entry_items')
            ->join('journal_entries', 'journal_entry_items.journal_entry_id', '=', 'journal_entries.id')
            ->where('journal_entries.company_id', $companyId)
            ->where('journal_entries.date', '<=', $endDate)
            ->select(
                'journal_entry_items.account_id',
                DB::raw('SUM(journal_entry_items.debit) as total_debit'),
                DB::raw('SUM(journal_entry_items.credit) as total_credit')
            )
            ->groupBy('journal_entry_items.account_id')
            ->get()
            ->keyBy('account_id');

        // 2. Get Accounts Map
        $accounts = Account::where('company_id', $companyId)->orderBy('code')->get();

        $this->assets = [];
        $this->liabilities = [];
        $this->equity = [];

        $revenueTotal = 0;
        $expenseTotal = 0;

        foreach ($accounts as $account) {
            $balanceData = $balances->get($account->id);
            $debit = $balanceData ? $balanceData->total_debit : 0;
            $credit = $balanceData ? $balanceData->total_credit : 0;
            $net = 0;

            // Categorize
            switch ($account->type) {
                case AccountType::Asset:
                    $net = $debit - $credit; // Normal Debit
                    if ($net != 0) {
                        $this->assets[] = ['name' => $account->name, 'code' => $account->code, 'amount' => $net];
                    }
                    break;

                case AccountType::Liability:
                    $net = $credit - $debit; // Normal Credit
                    if ($net != 0) {
                        $this->liabilities[] = ['name' => $account->name, 'code' => $account->code, 'amount' => $net];
                    }
                    break;

                case AccountType::Equity:
                    $net = $credit - $debit; // Normal Credit
                    if ($net != 0) {
                        $this->equity[] = ['name' => $account->name, 'code' => $account->code, 'amount' => $net];
                    }
                    break;

                case AccountType::Revenue:
                    $revenueTotal += ($credit - $debit);
                    break;

                case AccountType::Expense:
                    $expenseTotal += ($debit - $credit);
                    break;
            }
        }

        // 3. Calculate Totals
        $this->totalAssets = collect($this->assets)->sum('amount');
        $this->totalLiabilities = collect($this->liabilities)->sum('amount');

        // 4. Calculate Net Income (Current Earnings)
        $this->netIncome = $revenueTotal - $expenseTotal;

        // Add Net Income to Equity Section
        // This creates the link between Income Statement and Balance Sheet
        if ($this->netIncome != 0) {
            $this->equity[] = [
                'name' => 'Current Earnings (Net Income)',
                'code' => '---',
                'amount' => $this->netIncome
            ];
        }

        $this->totalEquity = collect($this->equity)->sum('amount');
    }

    public function submit(): void
    {
        $this->generateReport();
    }
}
