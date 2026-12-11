<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">حركة صنف: {{ $inventory->name }}</h2>
            <a href="{{ route('inventory.index') }}" class="text-sm text-gray-600 hover:underline">← العودة للمخزن</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-3">{{ session('success') }}</div>
            @endif

            <!-- بطاقات الملخص -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow p-6 border-r-4 border-indigo-500">
                    <div class="text-sm text-gray-500">الرصيد الحالي</div>
                    <div class="text-2xl font-bold text-indigo-700">{{ number_format($inventory->current_quantity, 3) }} <span class="text-sm">{{ $inventory->unit }}</span></div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-sm text-gray-500">الحد الأدنى</div>
                    <div class="text-2xl font-bold text-gray-700">{{ number_format($inventory->min_quantity, 3) }} <span class="text-sm">{{ $inventory->unit }}</span></div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-sm text-gray-500">قيمة المخزون التقديرية</div>
                    <div class="text-2xl font-bold text-emerald-600">{{ number_format($inventory->current_quantity * $inventory->avg_unit_price, 0) }} <span class="text-sm">أوقية</span></div>
                </div>
            </div>

            @if(auth()->user()->isAdmin())
                <div class="bg-white rounded-lg shadow p-4">
                    <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">تسجيل حركة جديدة (وارد / منصرف)</h3>
                    <form action="{{ route('inventory.movements.store', $inventory) }}" method="POST" class="grid grid-cols-1 md:grid-cols-6 gap-3">
                        @csrf
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">نوع الحركة</label>
                            <select name="direction" required class="w-full border-gray-300 rounded text-sm">
                                <option value="in">وارد (إضافة)</option>
                                <option value="out">منصرف (صرف)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">التاريخ</label>
                            <input type="date" name="movement_date" required value="{{ now()->format('Y-m-d') }}" class="w-full border-gray-300 rounded text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">الكمية</label>
                            <input type="number" step="0.001" name="quantity" required class="w-full border-gray-300 rounded text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">سعر الوحدة (للوارد)</label>
                            <input type="number" step="0.01" name="unit_price" value="0" class="w-full border-gray-300 rounded text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">السبب / الجهة</label>
                            <input type="text" name="reason" placeholder="مثال: زراعة قطاع أ" class="w-full border-gray-300 rounded text-sm">
                        </div>
                        <div class="flex items-end">
                            <button class="w-full px-4 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">تأكيد الحركة</button>
                        </div>
                    </form>
                </div>
            @endif

            <!-- سجل الحركات -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-right">التاريخ</th>
                            <th class="px-4 py-3 text-right">النوع</th>
                            <th class="px-4 py-3 text-right">الكمية</th>
                            <th class="px-4 py-3 text-right">سعر الوحدة</th>
                            <th class="px-4 py-3 text-right">الإجمالي</th>
                            <th class="px-4 py-3 text-right">السبب / ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($inventory->movements as $mov)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $mov->movement_date->format('Y-m-d') }}</td>
                                <td class="px-4 py-3">
                                    @if($mov->direction === 'in')
                                        <span class="text-green-600 font-bold">وارد</span>
                                    @else
                                        <span class="text-red-600 font-bold">منصرف</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-semibold">{{ number_format($mov->quantity, 3) }} {{ $inventory->unit }}</td>
                                <td class="px-4 py-3 text-gray-500">{{ number_format($mov->unit_price, 2) }}</td>
                                <td class="px-4 py-3 font-semibold">{{ number_format($mov->total_price, 2) }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $mov->reason ?: $mov->notes ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-8 text-gray-400">لا توجد حركات مسجلة لهذا الصنف</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>