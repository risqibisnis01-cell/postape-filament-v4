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
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Balance Sheet</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                As of {{ \Carbon\Carbon::parse($data['endDate'])->format('d M Y') }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- LEFT COLUMN: ASSETS --}}
            <div>
                <h3
                    class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2 uppercase tracking-wider border-b pb-2">
                    Assets</h3>
                <table class="w-full text-sm">
                    <tbody>
                        @forelse($assets as $item)
                            <tr class="border-b border-gray-100 dark:border-gray-800">
                                <td class="py-2 pl-2 text-gray-600 dark:text-gray-400">{{ $item['code'] }} -
                                    {{ $item['name'] }}</td>
                                <td class="py-2 text-right font-medium text-gray-900 dark:text-white">
                                    {{ number_format($item['amount'], 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="py-2 pl-2 text-gray-400 italic">No assets recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="font-bold bg-blue-50 dark:bg-blue-900/20">
                            <td class="py-3 pl-2 text-blue-800 dark:text-blue-400">TOTAL ASSETS</td>
                            <td class="py-3 text-right text-blue-800 dark:text-blue-400">
                                {{ number_format($totalAssets, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- RIGHT COLUMN: LIABILITIES & EQUITY --}}
            <div>
                {{-- LIABILITIES --}}
                <h3
                    class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2 uppercase tracking-wider border-b pb-2">
                    Liabilities</h3>
                <table class="w-full text-sm mb-8">
                    <tbody>
                        @forelse($liabilities as $item)
                            <tr class="border-b border-gray-100 dark:border-gray-800">
                                <td class="py-2 pl-2 text-gray-600 dark:text-gray-400">{{ $item['code'] }} -
                                    {{ $item['name'] }}</td>
                                <td class="py-2 text-right font-medium text-gray-900 dark:text-white">
                                    {{ number_format($item['amount'], 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="py-2 pl-2 text-gray-400 italic">No liabilities recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="font-bold bg-yellow-50 dark:bg-yellow-900/20">
                            <td class="py-3 pl-2 text-yellow-800 dark:text-yellow-400">TOTAL LIABILITIES</td>
                            <td class="py-3 text-right text-yellow-800 dark:text-yellow-400">
                                {{ number_format($totalLiabilities, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>

                {{-- EQUITY --}}
                <h3
                    class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2 uppercase tracking-wider border-b pb-2">
                    Equity</h3>
                <table class="w-full text-sm">
                    <tbody>
                        @forelse($equity as $item)
                            <tr class="border-b border-gray-100 dark:border-gray-800">
                                <td class="py-2 pl-2 text-gray-600 dark:text-gray-400">{{ $item['code'] }} -
                                    {{ $item['name'] }}</td>
                                <td class="py-2 text-right font-medium text-gray-900 dark:text-white">
                                    {{ number_format($item['amount'], 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="py-2 pl-2 text-gray-400 italic">No equity recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="font-bold bg-purple-50 dark:bg-purple-900/20">
                            <td class="py-3 pl-2 text-purple-800 dark:text-purple-400">TOTAL EQUITY</td>
                            <td class="py-3 text-right text-purple-800 dark:text-purple-400">
                                {{ number_format($totalEquity, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>

                {{-- TOTAL LIAB + EQUITY --}}
                <div
                    class="mt-4 pt-4 border-t-2 border-gray-900 dark:border-gray-100 flex justify-between items-center">
                    <h4 class="font-bold text-gray-900 dark:text-white uppercase">Total Liabilities & Equity</h4>
                    <div class="text-xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($totalLiabilities + $totalEquity, 2) }}
                    </div>
                </div>
            </div>
        </div>

        {{-- CHECK BALANCE --}}
        @if (round($totalAssets, 2) == round($totalLiabilities + $totalEquity, 2))
            <div
                class="mt-8 p-4 bg-green-100 text-green-800 rounded-lg text-center font-semibold dark:bg-green-900 dark:text-green-200">
                ✓ The Balance Sheet is Balanced.
            </div>
        @else
            <div
                class="mt-8 p-4 bg-red-100 text-red-800 rounded-lg text-center font-semibold dark:bg-red-900 dark:text-red-200">
                ⚠ Warning: Assets do not equal Liabilities + Equity. Difference:
                {{ number_format($totalAssets - ($totalLiabilities + $totalEquity), 2) }}
            </div>
        @endif

    </x-filament::section>
</x-filament-panels::page>
