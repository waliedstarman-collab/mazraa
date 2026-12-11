<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">سجل صيانة: {{ $asset->name }}</h2>
            <a href="{{ route('assets.index') }}" class="text-sm text-gray-600 hover:underline">← العودة للأصول</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-3">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow p-6 border-r-4 border-indigo-500">
                    <div class="text-sm text-gray-500">تكلفة الشراء</div>
                    <div class="text-2xl font-bold text-indigo-700">{{ number_format($asset->purchase_cost, 2) }} <span class="text-sm">أوقية</span></div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-sm text-gray-500">إجمالي الصيانة</div>
                    <div class="text-2xl font-bold text-orange-600">{{ number_format($asset->maintenance->sum('cost'), 2) }} <span class="text-sm">أوقية</span></div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-sm text-gray-500">تاريخ الشراء</div>
                    <div class="text-xl font-bold text-gray-800">{{ $asset->purchase_date->format('Y-m-d') }}</div>
                </div>
            </div>

            @if(auth()->user()->isAdmin())
                <div class="bg-white rounded-lg shadow p-4">
                    <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">تسجيل عملية صيانة جديدة</h3>
                    <form action="{{ route('assets.maintenance.store', $asset) }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-3">
                        @csrf
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">التاريخ</label>
                            <input type="date" name="maintenance_date" required value="{{ now()->format('Y-m-d') }}" class="w-full border-gray-300 rounded text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs text-gray-500 mb-1">وصف الصيانة</label>
                            <input type="text" name="description" required placeholder="تغيير زيت، إصلاح عطل..." class="w-full border-gray-300 rounded text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">التكلفة</label>
                            <input type="number" step="0.01" name="cost" required class="w-full border-gray-300 rounded text-sm">
                        </div>
                        <div class="flex items-end">
                            <button class="w-full px-4 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">تأكيد</button>
                        </div>
                    </form>
                </div>
            @endif

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-right">التاريخ</th>
                            <th class="px-4 py-3 text-right">الوصف</th>
                            <th class="px-4 py-3 text-right">التكلفة</th>
                            <th class="px-4 py-3 text-right">الفني</th>
                            @if(auth()->user()->isAdmin())
                                <th class="px-4 py-3 text-right">إجراء</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($asset->maintenance as $maint)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $maint->maintenance_date->format('Y-m-d') }}</td>
                                <td class="px-4 py-3 font-semibold">{{ $maint->description }}</td>
                                <td class="px-4 py-3 text-red-600 font-bold">{{ number_format($maint->cost, 2) }}</td>
                                <td class="px-4 py-3 text-gray-500">{{ $maint->technician ?: '—' }}</td>
                                @if(auth()->user()->isAdmin())
                                    <td class="px-4 py-3">
                                        <form action="{{ route('assets.maintenance.destroy', $maint) }}" method="POST" onsubmit="return confirm('حذف السجل؟')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-500 hover:underline text-xs">حذف</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-8 text-gray-400">لا توجد عمليات صيانة مسجلة لهذا الأصل</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>