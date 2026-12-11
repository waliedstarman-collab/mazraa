<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">الإيرادات</h2>
            <div class="flex gap-2">
                <a href="{{ route('revenues.export', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 text-sm">
                    📥 تصدير Excel
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('revenues.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">+ إضافة إيراد</a>
                @endif
            </div>
        </div>
    </x-slot>
    
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-3">{{ session('success') }}</div>
            @endif
            
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="text-sm text-green-700">إجمالي الإيرادات</div>
                <div class="text-xl font-bold text-green-900">{{ number_format($total, 0) }} أوقية</div>
            </div>
            
            <form method="GET" class="bg-white rounded-lg shadow p-4 grid grid-cols-1 md:grid-cols-3 gap-3">
                <input type="date" name="from" value="{{ request('from') }}" class="border-gray-300 rounded text-sm">
                <input type="date" name="to" value="{{ request('to') }}" class="border-gray-300 rounded text-sm">
                <div class="flex gap-2">
                    <button class="px-4 py-2 bg-gray-800 text-white rounded text-sm flex-1">تصفية</button>
                    <a href="{{ route('revenues.index') }}" class="px-4 py-2 bg-gray-200 rounded text-sm">مسح</a>
                </div>
            </form>
            
            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-right">التاريخ</th>
                            <th class="px-4 py-3 text-right">النوع</th>
                            <th class="px-4 py-3 text-right">البيان</th>
                            <th class="px-4 py-3 text-right">المبلغ</th>
                            <th class="px-4 py-3 text-right">العميل</th>
                            <th class="px-4 py-3 text-right">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($revenues as $rev)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 whitespace-nowrap">{{ $rev->revenue_date->format('Y-m-d') }}</td>
                                <td class="px-4 py-3 text-xs">{{ $rev->type === 'crop_sale' ? 'بيع محصول' : 'أخرى' }}</td>
                                <td class="px-4 py-3">{{ $rev->description }}</td>
                                <td class="px-4 py-3 font-semibold">{{ number_format($rev->amount, 2) }} <span class="text-xs text-gray-500">أوقية</span></td>
                                <td class="px-4 py-3">{{ $rev->customer_name ?: '—' }}</td>
                                <td class="px-4 py-3">
                                    @if(auth()->user()->isAdmin())
                                        <div class="flex gap-3">
                                            <a href="{{ route('revenues.edit', $rev) }}" class="text-indigo-600 hover:underline text-xs">تعديل</a>
                                            <form action="{{ route('revenues.destroy', $rev) }}" method="POST" onsubmit="return confirm('حذف الإيراد؟')" class="inline">
                                                @csrf @method('DELETE')
                                                <button class="text-red-600 hover:underline text-xs">حذف</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-12 text-center text-gray-500">لا توجد إيرادات بعد</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $revenues->links() }}
        </div>
    </div>
</x-app-layout>