<x-filament-panels::page>
    <div class="fi-section rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th class="px-6 py-3">Code</th>
                        <th class="px-6 py-3">Account Name</th>
                        <th class="px-6 py-3">Type</th>
                        <th class="px-6 py-3 text-right">Debit</th>
                        <th class="px-6 py-3 text-right">Credit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reportData as $row)
                        <tr
                            class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{ $row['code'] }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $row['name'] }}
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="bg-blue-100 text-blue-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300">
                                    {{ $row['type'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                {{ $row['debit'] > 0 ? number_format($row['debit'], 2) : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                {{ $row['credit'] > 0 ? number_format($row['credit'], 2) : '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="font-bold text-gray-900 dark:text-white bg-gray-100 dark:bg-gray-700">
                        <td colspan="3" class="px-6 py-4 text-right">TOTALS</td>
                        <td class="px-6 py-4 text-right text-green-600">
                            {{ number_format($totalDebit, 2) }}
                        </td>
                        <td class="px-6 py-4 text-right text-green-600">
                            {{ number_format($totalCredit, 2) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if (round($totalDebit, 2) !== round($totalCredit, 2))
            <div class="mt-4 p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400"
                role="alert">
                <span class="font-medium">Warning!</span> The Trial Balance is not balanced. Please check your Journal
                Entries.
            </div>
        @else
            <div class="mt-4 p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400"
                role="alert">
                <span class="font-medium">Balanced.</span> Your books are in order.
            </div>
        @endif
    </div>
</x-filament-panels::page>
