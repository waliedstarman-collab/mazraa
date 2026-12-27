@php
    $totalTransfers = \App\Models\BankTransfer::sum('amount');
    $totalExpenses  = \App\Models\Expense::sum('amount');
    $difference     = $totalTransfers - $totalExpenses;

    if ($difference == 0) {
        $bg = 'bg-gray-50 border-gray-300 text-gray-800';
        $statusText = 'متعادل';
    } elseif ($difference < 0) {
        $bg = 'bg-red-50 border-red-300 text-red-800';
        $statusText = 'المصروفات أكثر';
    } else {
        $bg = 'bg-green-50 border-green-300 text-green-800';
        $statusText = 'التحويلات أكثر';
    }
@endphp

<div class="bg-white rounded-lg shadow p-6 h-full flex flex-col justify-between" dir="rtl">
    <div class="text-sm font-bold text-gray-700 mb-3">حالة الحساب المالي</div>

    <div class="rounded border {{ $bg }} p-3 space-y-2 text-sm">
        <div class="flex justify-between items-center gap-2">
            <span class="opacity-75">التحويلات:</span>
            <span class="font-bold whitespace-nowrap">{{ number_format($totalTransfers, 2) }} MRU</span>
        </div>
        <div class="flex justify-between items-center gap-2">
            <span class="opacity-75">المصروفات:</span>
            <span class="font-bold whitespace-nowrap">{{ number_format($totalExpenses, 2) }} MRU</span>
        </div>
        <div class="border-t {{ $difference == 0 ? 'border-gray-300' : ($difference < 0 ? 'border-red-300' : 'border-green-300') }} pt-2 flex justify-between items-center gap-2">
            <span class="opacity-75">الفرق:</span>
            <span class="font-bold whitespace-nowrap">{{ number_format($difference, 2) }} MRU</span>
        </div>
    </div>

    <div class="mt-3 text-center text-sm font-bold">{{ $statusText }}</div>
</div>