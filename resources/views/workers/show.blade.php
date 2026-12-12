<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">كشف حساب: {{ $worker->name }}</h2>
            <a href="{{ route('workers.index') }}" class="text-sm text-gray-600 hover:underline">← العودة للعمال</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-3">{{ session('success') }}</div>
            @endif

            <!-- بطاقات الملخص -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-sm text-gray-500">الراتب الأساسي</div>
                    <div class="text-2xl font-bold text-indigo-700">{{ number_format($worker->monthly_salary, 2) }} <span class="text-sm">أوقية</span></div>
                </div>
                <div class="bg-white rounded-lg shadow p-6 border-b-4 border-red-500">
                    <div class="text-sm text-gray-500">سلف غير مخصومة</div>
                    <div class="text-2xl font-bold text-red-600">{{ number_format($unpaidAdvances, 2) }} <span class="text-sm">أوقية</span></div>
                </div>
                <div class="bg-white rounded-lg shadow p-6 border-b-4 border-green-500">
                    <div class="text-sm text-gray-500">إجمالي الرواتب المصروفة</div>
                    <div class="text-2xl font-bold text-green-600">{{ number_format($totalPaid, 2) }} <span class="text-sm">أوقية</span></div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- قسم السلف -->
                <div class="space-y-4">
                    <div class="bg-white rounded-lg shadow p-4">
                        <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">تسجيل سلفة جديدة</h3>
                        @if(auth()->user()->isAdmin())
                        <form action="{{ route('workers.advances.store', $worker) }}" method="POST" class="flex gap-2 items-end">
                            @csrf
                            <div class="flex-1">
                                <label class="block text-xs text-gray-500 mb-1">التاريخ</label>
                                <input type="date" name="advance_date" required value="{{ now()->format('Y-m-d') }}" class="w-full border-gray-300 rounded text-sm">
                            </div>
                            <div class="flex-1">
                                <label class="block text-xs text-gray-500 mb-1">المبلغ</label>
                                <input type="number" step="0.01" name="amount" required class="w-full border-gray-300 rounded text-sm">
                            </div>
                            <div class="flex-1">
                                <label class="block text-xs text-gray-500 mb-1">السبب</label>
                                <input type="text" name="reason" placeholder="اختياري" class="w-full border-gray-300 rounded text-sm">
                            </div>
                            <button class="px-4 py-2 bg-red-600 text-white rounded text-sm hover:bg-red-700">إضافة</button>
                        </form>
                        @endif
                    </div>

                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-gray-700">
                                <tr>
                                    <th class="px-3 py-2 text-right">التاريخ</th>
                                    <th class="px-3 py-2 text-right">المبلغ</th>
                                    <th class="px-3 py-2 text-right">السبب</th>
                                    <th class="px-3 py-2 text-right">الحالة</th>
                                    <th class="px-3 py-2"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($worker->advances as $adv)
                                    <tr>
                                        <td class="px-3 py-2 whitespace-nowrap">{{ $adv->advance_date->format('Y-m-d') }}</td>
                                        <td class="px-3 py-2 font-semibold">{{ number_format($adv->amount, 2) }}</td>
                                        <td class="px-3 py-2">{{ $adv->reason ?: '—' }}</td>
                                        <td class="px-3 py-2">
                                            @if($adv->is_deducted)
                                                <span class="text-green-600 text-xs">مخصومة ({{ $adv->deduction_month }})</span>
                                            @else
                                                <span class="text-red-600 text-xs">غير مخصومة</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2 text-left">
                                            @if(auth()->user()->isAdmin())
                                            <form action="{{ route('workers.advances.destroy', $adv) }}" method="POST" onsubmit="return confirm('حذف السلفة؟')">
                                                @csrf @method('DELETE')
                                                <button class="text-red-400 hover:text-red-600 text-xs">حذف</button>
                                            </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center py-4 text-gray-400">لا توجد سلف مسجلة</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- قسم الرواتب -->
                <div class="space-y-4">
                    <div class="bg-white rounded-lg shadow p-4">
                        <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">صرف راتب شهر</h3>
                        @if(auth()->user()->isAdmin())
                        <form action="{{ route('workers.payments.store', $worker) }}" method="POST" class="grid grid-cols-2 gap-3">
                            @csrf
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">الشهر (YYYY-MM)</label>
                                <input type="month" name="payment_month" required value="{{ now()->format('Y-m') }}" class="w-full border-gray-300 rounded text-sm">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">تاريخ الدفع</label>
                                <input type="date" name="payment_date" required value="{{ now()->format('Y-m-d') }}" class="w-full border-gray-300 rounded text-sm">
                            </div>
                            <div>
                                <label class="block text-xs text-red-600 mb-1">خصم السلف</label>
                                <input type="number" step="0.01" name="advances_deducted" value="{{ $unpaidAdvances > 0 ? $unpaidAdvances : 0 }}" class="w-full border-gray-300 rounded text-sm">
                            </div>
                            <div>
                                <label class="block text-xs text-red-600 mb-1">خصومات أخرى</label>
                                <input type="number" step="0.01" name="other_deductions" value="0" class="w-full border-gray-300 rounded text-sm">
                            </div>
                            <div>
                                <label class="block text-xs text-green-600 mb-1">مكافآت</label>
                                <input type="number" step="0.01" name="bonuses" value="0" class="w-full border-gray-300 rounded text-sm">
                            </div>
                            <div class="flex items-end">
                                <button class="w-full px-4 py-2 bg-emerald-600 text-white rounded text-sm hover:bg-emerald-700">تأكيد الصرف</button>
                            </div>
                        </form>
                        @endif
                    </div>

                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-gray-700">
                                <tr>
                                    <th class="px-3 py-2 text-right">الشهر</th>
                                    <th class="px-3 py-2 text-right">الأساسي</th>
                                    <th class="px-3 py-2 text-right">الخصومات</th>
                                    <th class="px-3 py-2 text-right">الصافي</th>
                                    <th class="px-3 py-2 text-right">تاريخ الدفع</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($worker->payments->sortByDesc('payment_date') as $pay)
                                    <tr>
                                        <td class="px-3 py-2 font-semibold">{{ $pay->payment_month }}</td>
                                        <td class="px-3 py-2 text-gray-600">{{ number_format($pay->base_salary, 0) }}</td>
                                        <td class="px-3 py-2 text-red-600">{{ number_format($pay->advances_deducted + $pay->other_deductions, 0) }}</td>
                                        <td class="px-3 py-2 font-bold text-emerald-700">{{ number_format($pay->net_paid, 2) }}</td>
                                        <td class="px-3 py-2 text-xs text-gray-500">{{ $pay->payment_date->format('Y-m-d') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center py-4 text-gray-400">لا توجد رواتب مصروفة</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>