<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800">
                الموازنة التقديرية: {{ $type === 'capital' ? 'التأسيس والاستصلاح' : 'الموسم الزراعي' }}
            </h2>
            
            <div class="flex gap-2 items-center">
                <!-- زر تبديل النوع -->
                <div class="bg-gray-200 rounded-lg p-1 flex">
                    <a href="{{ route('budgets.index', ['season_id' => $season->id, 'type' => 'season']) }}" 
                       class="px-3 py-1 text-sm rounded-md {{ $type === 'season' ? 'bg-white shadow font-bold text-indigo-700' : 'text-gray-600' }}">
                        موسم زراعي
                    </a>
                    <a href="{{ route('budgets.index', ['season_id' => $season->id, 'type' => 'capital']) }}" 
                       class="px-3 py-1 text-sm rounded-md {{ $type === 'capital' ? 'bg-white shadow font-bold text-indigo-700' : 'text-gray-600' }}">
                        تأسيس واستصلاح
                    </a>
                </div>

                <!-- تصدير الإكسل -->
                <a href="{{ route('budgets.export', ['season_id' => $season->id, 'type' => $type]) }}" class="inline-flex items-center px-3 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 text-sm">📥 تصدير Excel</a>
                
                <!-- اختيار الموسم -->
                <form method="GET" class="flex gap-2">
                    <input type="hidden" name="type" value="{{ $type }}">
                    <select name="season_id" onchange="this.form.submit()" class="border-gray-300 rounded text-sm">
                        @foreach($seasons as $s)
                            <option value="{{ $s->id }}" @selected($season->id === $s->id)>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-3">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 rounded p-3">{{ session('error') }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-4">
                    <div class="text-sm text-indigo-700">إجمالي المخطط</div>
                    <div class="text-2xl font-bold text-indigo-900">{{ number_format($totalPlanned, 0) }} <span class="text-sm">أوقية</span></div>
                </div>
                <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                    <div class="text-sm text-orange-700">إجمالي الفعلي</div>
                    <div class="text-2xl font-bold text-orange-900">{{ number_format($totalActual, 0) }} <span class="text-sm">أوقية</span></div>
                </div>
                <div class="{{ $totalPlanned - $totalActual < 0 ? 'bg-red-50 border-red-200' : 'bg-green-50 border-green-200' }} border rounded-lg p-4">
                    <div class="text-sm {{ $totalPlanned - $totalActual < 0 ? 'text-red-700' : 'text-green-700' }}">المتبقي من الموازنة</div>
                    <div class="text-2xl font-bold {{ $totalPlanned - $totalActual < 0 ? 'text-red-900' : 'text-green-900' }}">{{ number_format($totalPlanned - $totalActual, 0) }} <span class="text-sm">أوقية</span></div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-4">
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-right">البند (الفئة)</th>
                                    <th class="px-4 py-3 text-right">المخطط</th>
                                    <th class="px-4 py-3 text-right">الفعلي</th>
                                    <th class="px-4 py-3 text-right">الفرق</th>
                                    <th class="px-4 py-3 text-right">نسبة الاستهلاك</th>
                                    @if(auth()->user()->isAdmin())
                                        <th class="px-4 py-3 text-right">إجراء</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($items as $item)
                                    @php 
                                        $diff = $item->planned_amount - $item->actual_amount;
                                        $percent = $item->planned_amount > 0 ? ($item->actual_amount / $item->planned_amount) * 100 : 0;
                                    @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 font-bold text-gray-900">{{ $item->name }}</td>
                                        <td class="px-4 py-3 text-indigo-700 font-semibold">{{ number_format($item->planned_amount, 0) }}</td>
                                        <td class="px-4 py-3 text-orange-600 font-semibold">{{ number_format($item->actual_amount, 0) }}</td>
                                        <td class="px-4 py-3 font-bold {{ $diff < 0 ? 'text-red-600' : 'text-green-600' }}">
                                            {{ number_format($diff, 0) }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="w-full bg-gray-200 rounded-full h-2 mb-1">
                                                <div class="{{ $percent > 100 ? 'bg-red-500' : 'bg-indigo-600' }} h-2 rounded-full" style="width: {{ min($percent, 100) }}%"></div>
                                            </div>
                                            <span class="text-xs {{ $percent > 100 ? 'text-red-600 font-bold' : 'text-gray-500' }}">{{ round($percent) }}%</span>
                                        </td>
                                        @if(auth()->user()->isAdmin())
                                            <td class="px-4 py-3">
                                                <div class="flex gap-2">
                                                    <form action="{{ route('budgets.items.update', $item) }}" method="POST" class="flex gap-1">
                                                        @csrf @method('PUT')
                                                        <input type="number" name="planned_amount" value="{{ $item->planned_amount }}" class="w-20 border-gray-300 rounded text-xs">
                                                        <button class="text-indigo-600 text-xs hover:underline">تعديل</button>
                                                    </form>
                                                    <form action="{{ route('budgets.items.destroy', $item) }}" method="POST" onsubmit="return confirm('حذف البند؟')">
                                                        @csrf @method('DELETE')
                                                        <button class="text-red-600 text-xs hover:underline">حذف</button>
                                                    </form>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center py-8 text-gray-400">لا توجد بنود في هذه الموازنة. أضف بنوداً من اليسار.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if(auth()->user()->isAdmin())
                    <div class="bg-white rounded-lg shadow p-4 h-fit">
                        <h3 class="font-bold text-gray-800 mb-3 border-b pb-2">إضافة بند للموازنة</h3>
                        <form action="{{ route('budgets.items.store', $budget) }}" method="POST" class="space-y-3">
                            @csrf
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">اختر الفئة</label>
                                <select name="expense_category_id" required class="w-full border-gray-300 rounded text-sm">
                                    <option value="">— اختر —</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">المبلغ المخطط (أوقية)</label>
                                <input type="number" step="0.01" name="planned_amount" required class="w-full border-gray-300 rounded text-sm">
                            </div>
                            <button class="w-full px-4 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">إضافة البند</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>