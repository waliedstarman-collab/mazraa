<x-app-layout>
       <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">الأصول والمعدات</h2>
            <div class="flex gap-2">
                <a href="{{ route('assets.export') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 text-sm">📥 تصدير Excel</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('assets.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">+ إضافة أصل</a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-3">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-4">
                    <div class="text-sm text-indigo-700">إجمالي تكلفة شراء الأصول</div>
                    <div class="text-xl font-bold text-indigo-900">{{ number_format($totalPurchaseCost, 0) }} أوقية</div>
                </div>
                <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                    <div class="text-sm text-orange-700">إجمالي تكاليف الصيانة</div>
                    <div class="text-xl font-bold text-orange-900">{{ number_format($totalMaintenanceCost, 0) }} أوقية</div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-right">اسم الأصل</th>
                            <th class="px-4 py-3 text-right">الفئة</th>
                            <th class="px-4 py-3 text-right">تاريخ الشراء</th>
                            <th class="px-4 py-3 text-right">تكلفة الشراء</th>
                            <th class="px-4 py-3 text-right">تكلفة الصيانة</th>
                            <th class="px-4 py-3 text-right">الحالة</th>
                            <th class="px-4 py-3 text-right">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($assets as $asset)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-bold text-gray-900">{{ $asset->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $asset->category ?: '—' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $asset->purchase_date->format('Y-m-d') }}</td>
                                <td class="px-4 py-3 font-semibold">{{ number_format($asset->purchase_cost, 2) }}</td>
                                <td class="px-4 py-3 text-orange-600">{{ number_format($asset->maintenance_sum_cost ?? 0, 2) }}</td>
                                <td class="px-4 py-3">
                                    @if($asset->status === 'active')
                                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded">يعمل</span>
                                    @elseif($asset->status === 'maintenance')
                                        <span class="px-2 py-1 bg-orange-100 text-orange-800 text-xs rounded">صيانة</span>
                                    @else
                                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded">غير نشط</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-3">
                                        <a href="{{ route('assets.show', $asset) }}" class="text-emerald-600 hover:underline text-xs font-bold">سجل الصيانة</a>
                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('assets.edit', $asset) }}" class="text-indigo-600 hover:underline text-xs">تعديل</a>
                                            <form action="{{ route('assets.destroy', $asset) }}" method="POST" onsubmit="return confirm('حذف الأصل؟')" class="inline">
                                                @csrf @method('DELETE')
                                                <button class="text-red-600 hover:underline text-xs">حذف</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-12 text-center text-gray-500">لا توجد أصول مسجلة</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $assets->links() }}
        </div>
    </div>
</x-app-layout>