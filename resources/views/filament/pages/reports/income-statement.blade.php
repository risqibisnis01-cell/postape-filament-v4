<x-filament-panels::page>
    {{-- Filter Form --}}
    <form wire:submit="submit">
        {{ $this->form }}
        <div class="mt-4 flex justify-end">
            <x-filament::button type="submit">
                Update Report
            </x-filament::button>
        </div>
    </form>

    {{-- Main Report Card --}}
    <x-filament::section class="mt-6">
        {{-- Header --}}
        <div class="text-center mb-8 border-b pb-4 border-gray-200 dark:border-gray-700">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Income Statement</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Period: {{ \Carbon\Carbon::parse($data['startDate'])->format('d M Y') }}
                to {{ \Carbon\Carbon::parse($data['endDate'])->format('d M Y') }}
            </p>
        </div>

        {{-- REVENUE SECTION --}}
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2 uppercase tracking-wider">Revenue</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <tbody>
                        @forelse($revenues as $item)
                            <tr class="border-b border-gray-100 dark:border-gray-800">
                                <td class="py-2 pl-4 text-gray-600 dark:text-gray-400">{{ $item['code'] }} -
                                    {{ $item['name'] }}</td>
                                <td class="py-2 text-right font-medium text-gray-900 dark:text-white">
                                    {{ number_format($item['amount'], 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="py-2 pl-4 text-gray-400 italic">No revenue recorded for this
                                    period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="font-bold bg-green-50 dark:bg-green-900/20">
                            <td class="py-3 pl-4 text-green-800 dark:text-green-400">TOTAL REVENUE</td>
                            <td class="py-3 text-right text-green-800 dark:text-green-400">
                                {{ number_format($totalRevenue, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- EXPENSE SECTION --}}
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2 uppercase tracking-wider">Operating
                Expenses</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <tbody>
                        @forelse($expenses as $item)
                            <tr class="border-b border-gray-100 dark:border-gray-800">
                                <td class="py-2 pl-4 text-gray-600 dark:text-gray-400">{{ $item['code'] }} -
                                    {{ $item['name'] }}</td>
                                <td class="py-2 text-right font-medium text-gray-900 dark:text-white">
                                    {{ number_format($item['amount'], 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="py-2 pl-4 text-gray-400 italic">No expenses recorded for this
                                    period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="font-bold bg-red-50 dark:bg-red-900/20">
                            <td class="py-3 pl-4 text-red-800 dark:text-red-400">TOTAL EXPENSES</td>
                            <td class="py-3 text-right text-red-800 dark:text-red-400">
                                ({{ number_format($totalExpense, 2) }})
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- NET PROFIT SECTION --}}
        <div class="border-t-2 border-gray-900 dark:border-gray-100 pt-4 mt-4">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">NET PROFIT (LOSS)</h3>
                <div class="text-2xl font-bold {{ $netProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    {{ number_format($netProfit, 2) }}
                </div>
            </div>
        </div>
    </x-filament::section>
</x-filament-panels::page>
