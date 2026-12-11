<x-app-layout>
        <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">المخزن</h2>
            <div class="flex gap-2">
                <a href="{{ route('inventory.export') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 text-sm">📥 تصدير Excel</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('inventory.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">+ إضافة صنف</a>
                @endif
            </div>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-3">{{ session('success') }}</div>
            @endif

            @if($lowStockCount > 0)
                <div class="bg-red-50 border border-red-200 text-red-800 rounded p-3 font-bold flex items-center gap-2">
                    ⚠️ تنبيه: هناك {{ $lowStockCount }} أصناف وصلت للحد الأدنى للمخزون!
                </div>
            @endif

            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-right">اسم الصنف</th>
                            <th class="px-4 py-3 text-right">الفئة</th>
                            <th class="px-4 py-3 text-right">الرصيد الحالي</th>
                            <th class="px-4 py-3 text-right">متوسط السعر</th>
                            <th class="px-4 py-3 text-right">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($items as $item)
                            <tr class="hover:bg-gray-50 {{ $item->current_quantity <= $item->min_quantity ? 'bg-red-50' : '' }}">
                                <td class="px-4 py-3 font-semibold text-gray-900">{{ $item->name }}</td>
                                <td class="px-4 py-3">{{ $item->category }}</td>
                                <td class="px-4 py-3 font-bold {{ $item->current_quantity <= $item->min_quantity ? 'text-red-600' : 'text-emerald-600' }}">
                                    {{ number_format($item->current_quantity, 3) }} <span class="text-xs text-gray-500">{{ $item->unit }}</span>
                                </td>
                                <td class="px-4 py-3">{{ number_format($item->avg_unit_price, 2) }} <span class="text-xs text-gray-500">أوقية</span></td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('inventory.show', $item) }}" class="text-indigo-600 hover:underline text-xs font-bold">عرض الحركات وإدارة</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-12 text-center text-gray-500">لا يوجد أصناف في المخزن</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $items->links() }}
        </div>
    </div>
</x-app-layout>