<x-app-layout>
        <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">المستحقات (ما لك وما عليك)</h2>
            <div class="flex gap-2">
                <a href="{{ route('accounts.export', ['type' => 'payables']) }}" class="inline-flex items-center px-3 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 text-xs">📥 ما عليّ (Excel)</a>
                <a href="{{ route('accounts.export', ['type' => 'receivables']) }}" class="inline-flex items-center px-3 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 text-xs">📥 ما لي (Excel)</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-3">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="text-sm text-red-700">إجمالي ما عليك (التزامات)</div>
                    <div class="text-2xl font-bold text-red-900">{{ number_format($totalPayables, 2) }} <span class="text-sm">أوقية</span></div>
                </div>
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="text-sm text-green-700">إجمالي ما لك (مستحقات)</div>
                    <div class="text-2xl font-bold text-green-900">{{ number_format($totalReceivables, 2) }} <span class="text-sm">أوقية</span></div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- قسم ما عليك -->
                <div class="space-y-4">
                    @if(auth()->user()->isAdmin())
                        <div class="bg-white rounded-lg shadow p-4 border-t-4 border-red-500">
                            <h3 class="font-bold text-gray-800 mb-3">إضافة التزام جديد (دين عليك)</h3>
                            <form action="{{ route('accounts.payables.store') }}" method="POST" class="space-y-3">
                                @csrf
                                <input type="text" name="creditor_name" placeholder="اسم الدائن (المورد/المقاول)" required class="w-full border-gray-300 rounded text-sm">
                                <input type="text" name="description" placeholder="البيان (مثال: شراء سماد آجل)" required class="w-full border-gray-300 rounded text-sm">
                                <div class="flex gap-2">
                                    <input type="number" step="0.01" name="total_amount" placeholder="المبلغ الإجمالي" required class="w-full border-gray-300 rounded text-sm">
                                    <input type="date" name="due_date" class="w-full border-gray-300 rounded text-sm text-gray-500">
                                </div>
                                <button class="w-full px-4 py-2 bg-red-600 text-white rounded text-sm hover:bg-red-700">إضافة الالتزام</button>
                            </form>
                        </div>
                    @endif

                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-gray-700">
                                <tr>
                                    <th class="px-3 py-2 text-right">الدائن والبيان</th>
                                    <th class="px-3 py-2 text-right">المتبقي</th>
                                    <th class="px-3 py-2 text-right">الحالة</th>
                                    <th class="px-3 py-2">إجراء</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($payables as $pay)
                                    <tr>
                                        <td class="px-3 py-2">
                                            <div class="font-bold text-gray-900">{{ $pay->creditor_name }}</div>
                                            <div class="text-xs text-gray-500">{{ $pay->description }}</div>
                                        </td>
                                        <td class="px-3 py-2 font-bold text-red-600">{{ number_format($pay->remaining_amount, 2) }}</td>
                                        <td class="px-3 py-2">
                                            @if($pay->status === 'paid')
                                                <span class="text-green-600 text-xs font-bold">مسدد</span>
                                            @elseif($pay->status === 'partial')
                                                <span class="text-orange-500 text-xs font-bold">جزئي</span>
                                            @else
                                                <span class="text-red-500 text-xs font-bold">غير مسدد</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2">
                                            @if($pay->status !== 'paid' && auth()->user()->isAdmin())
                                                <form action="{{ route('accounts.payables.pay', $pay) }}" method="POST" class="flex gap-1">
                                                    @csrf
                                                    <input type="number" step="0.01" name="amount" placeholder="سداد" class="w-16 border-gray-300 rounded text-xs">
                                                    <button class="bg-gray-800 text-white px-2 rounded text-xs">دفع</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-4 text-gray-400">لا توجد التزامات</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- قسم ما لك -->
                <div class="space-y-4">
                    @if(auth()->user()->isAdmin())
                        <div class="bg-white rounded-lg shadow p-4 border-t-4 border-green-500">
                            <h3 class="font-bold text-gray-800 mb-3">إضافة مستحق جديد (دين لك)</h3>
                            <form action="{{ route('accounts.receivables.store') }}" method="POST" class="space-y-3">
                                @csrf
                                <input type="text" name="debtor_name" placeholder="اسم المدين (العميل)" required class="w-full border-gray-300 rounded text-sm">
                                <input type="text" name="description" placeholder="البيان (مثال: بيع محصول)" required class="w-full border-gray-300 rounded text-sm">
                                <div class="flex gap-2">
                                    <input type="number" step="0.01" name="total_amount" placeholder="المبلغ الإجمالي" required class="w-full border-gray-300 rounded text-sm">
                                    <input type="date" name="due_date" class="w-full border-gray-300 rounded text-sm text-gray-500">
                                </div>
                                <button class="w-full px-4 py-2 bg-green-600 text-white rounded text-sm hover:bg-green-700">إضافة المستحق</button>
                            </form>
                        </div>
                    @endif

                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-gray-700">
                                <tr>
                                    <th class="px-3 py-2 text-right">المدين والبيان</th>
                                    <th class="px-3 py-2 text-right">المتبقي</th>
                                    <th class="px-3 py-2 text-right">الحالة</th>
                                    <th class="px-3 py-2">إجراء</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($receivables as $rec)
                                    <tr>
                                        <td class="px-3 py-2">
                                            <div class="font-bold text-gray-900">{{ $rec->debtor_name }}</div>
                                            <div class="text-xs text-gray-500">{{ $rec->description }}</div>
                                        </td>
                                        <td class="px-3 py-2 font-bold text-green-600">{{ number_format($rec->remaining_amount, 2) }}</td>
                                        <td class="px-3 py-2">
                                            @if($rec->status === 'paid')
                                                <span class="text-green-600 text-xs font-bold">مستلم</span>
                                            @elseif($rec->status === 'partial')
                                                <span class="text-orange-500 text-xs font-bold">جزئي</span>
                                            @else
                                                <span class="text-red-500 text-xs font-bold">غير مستلم</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2">
                                            @if($rec->status !== 'paid' && auth()->user()->isAdmin())
                                                <form action="{{ route('accounts.receivables.receive', $rec) }}" method="POST" class="flex gap-1">
                                                    @csrf
                                                    <input type="number" step="0.01" name="amount" placeholder="استلام" class="w-16 border-gray-300 rounded text-xs">
                                                    <button class="bg-gray-800 text-white px-2 rounded text-xs">استلام</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-4 text-gray-400">لا توجد مستحقات</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>