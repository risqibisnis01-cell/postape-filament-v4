<?php

namespace App\Filament\Pages\Reports;

use App\Enums\AccountType;
use App\Models\Account;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use UnitEnum;

class IncomeStatement extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentCurrencyDollar;

    protected static string|UnitEnum|null $navigationGroup = 'Reports';

    protected static ?int $navigationSort = 4;

    protected static ?string $title = 'Income Statement (P&L)';

    protected string $view = 'filament.pages.reports.income-statement';

    /**
     * @var array<string, string>
     */
    public ?array $data = [];

    // Report Data
    public array $revenues = [];
    public array $expenses = [];
    public float $totalRevenue = 0;
    public float $totalExpense = 0;
    public float $netProfit = 0;

    public static function canAccess(): bool
    {
        return auth()->user()->can('view_financial_reports');
    }

    public function mount(): void
    {
        // Default to current month
        $this->form->fill([
            'startDate' => now()->startOfMonth()->format('Y-m-d'),
            'endDate' => now()->endOfMonth()->format('Y-m-d'),
        ]);

        $this->generateReport();
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->components([
                Section::make('Filter Period')
                    ->schema([
                        DatePicker::make('startDate')
                            ->label('From Date')
                            ->required(),

                        DatePicker::make('endDate')
                            ->label('To Date')
                            ->required()
                            ->afterOrEqual('startDate'),
                    ])
                    ->columns(2)
            ])
            ->statePath('data');
    }

    public function generateReport(): void
    {
        $data = $this->form->getState();
        $companyId = filament()->getTenant()->id;
        $startDate = $data['startDate'];
        $endDate = $data['endDate'];

        // 1. Get Accounts
        $accounts = Account::where('company_id', $companyId)
            ->whereIn('type', [AccountType::Revenue, AccountType::Expense])
            ->orderBy('code')
            ->get();

        // 2. Calculate Balances for the Period
        // Note: For P&L, we only care about transactions WITHIN the date range.
        $movements = DB::table('journal_entry_items')
            ->join('journal_entries', 'journal_entry_items.journal_entry_id', '=', 'journal_entries.id')
            ->where('journal_entries.company_id', $companyId)
            ->whereBetween('journal_entries.date', [$startDate, $endDate])
            ->select(
                'journal_entry_items.account_id',
                DB::raw('SUM(journal_entry_items.credit) as credit'),
                DB::raw('SUM(journal_entry_items.debit) as debit')
            )
            ->groupBy('journal_entry_items.account_id')
            ->get()
            ->keyBy('account_id');

        // Reset
        $this->revenues = [];
        $this->expenses = [];
        $this->totalRevenue = 0;
        $this->totalExpense = 0;

        foreach ($accounts as $account) {
            $movement = $movements->get($account->id);

            if (!$movement) continue;

            $val = 0;

            if ($account->type === AccountType::Revenue) {
                // Revenue increases on Credit
                $val = $movement->credit - $movement->debit;
                if ($val != 0) {
                    $this->revenues[] = ['name' => $account->name, 'code' => $account->code, 'amount' => $val];
                    $this->totalRevenue += $val;
                }
            } else {
                // Expense increases on Debit
                $val = $movement->debit - $movement->credit;
                if ($val != 0) {
                    $this->expenses[] = ['name' => $account->name, 'code' => $account->code, 'amount' => $val];
                    $this->totalExpense += $val;
                }
            }
        }

        $this->netProfit = $this->totalRevenue - $this->totalExpense;
    }

    // Triggered when filter changes
    public function updatedData(): void
    {
        $this->generateReport();
    }

    // Helper for the submit button
    public function submit(): void
    {
        $this->generateReport();
    }
}
