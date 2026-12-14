<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">المصروفات</h2>
            <div class="flex gap-2">
                <a href="{{ route('expenses.export', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 text-sm">
                    📥 تصدير Excel
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('expenses.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">+ إضافة مصروف</a>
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
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="text-sm text-yellow-700">إجمالي التأسيس</div>
                    <div class="text-xl font-bold text-yellow-900">{{ number_format($totalCapital, 0) }} أوقية</div>
                </div>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="text-sm text-blue-700">إجمالي الموسم</div>
                    <div class="text-xl font-bold text-blue-900">{{ number_format($totalSeason, 0) }} أوقية</div>
                </div>
            </div>

            <form method="GET" class="bg-white rounded-lg shadow p-4 grid grid-cols-1 md:grid-cols-5 gap-3">
                <select name="type" class="border-gray-300 rounded text-sm">
                    <option value="">كل الأنواع</option>
                    <option value="capital" @selected(request('type')==='capital')>تأسيس</option>
                    <option value="season" @selected(request('type')==='season')>موسم</option>
                </select>
                <select name="category_id" class="border-gray-300 rounded text-sm">
                    <option value="">كل الفئات</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(request('category_id')===$cat->id)>{{ $cat->name }} ({{ $cat->type === 'capital' ? 'تأسيس' : 'موسم' }})</option>
                    @endforeach
                </select>
                <input type="date" name="from" value="{{ request('from') }}" class="border-gray-300 rounded text-sm">
                <input type="date" name="to" value="{{ request('to') }}" class="border-gray-300 rounded text-sm">
                <div class="flex gap-2">
                    <button class="px-4 py-2 bg-gray-800 text-white rounded text-sm flex-1">تصفية</button>
                    <a href="{{ route('expenses.index') }}" class="px-4 py-2 bg-gray-200 rounded text-sm">مسح</a>
                </div>
            </form>

            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-right">التاريخ</th>
                            <th class="px-4 py-3 text-right">النوع</th>
                            <th class="px-4 py-3 text-right">الفئة</th>
                            <th class="px-4 py-3 text-right">البيان</th>
                            <th class="px-4 py-3 text-right">المبلغ</th>
                            <th class="px-4 py-3 text-right">الحالة</th>
                            <th class="px-4 py-3 text-right">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($expenses as $exp)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 whitespace-nowrap">{{ $exp->expense_date->format('Y-m-d') }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded text-xs {{ $exp->type === 'capital' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ $exp->type === 'capital' ? 'تأسيس' : 'موسم' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ $exp->category?->name }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('expenses.show', $exp) }}" class="text-indigo-700 hover:underline font-medium">
                                        {{ $exp->description }}
                                    </a>
                                    @if($exp->attachments->count() > 0)
                                        <span class="text-xs text-emerald-600 ms-1">📎 ({{ $exp->attachments->count() }})</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-semibold whitespace-nowrap">{{ number_format($exp->amount, 2) }} <span class="text-xs text-gray-500">أوقية</span></td>
                                <td class="px-4 py-3">
                                    @if($exp->is_paid)
                                        <span class="text-green-700 text-xs">مدفوع</span>
                                    @else
                                        <span class="text-red-700 text-xs">آجل</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-3 items-center">
                                        <a href="{{ route('expenses.show', $exp) }}" class="text-emerald-600 hover:underline text-xs font-bold">📄 الفاتورة / التفاصيل</a>

                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('expenses.edit', $exp) }}" class="text-indigo-600 hover:underline text-xs">تعديل</a>
                                            <form action="{{ route('expenses.destroy', $exp) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')" class="inline">
                                                @csrf @method('DELETE')
                                                <button class="text-red-600 hover:underline text-xs">حذف</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-12 text-center text-gray-500">لا توجد مصروفات بعد</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $expenses->links() }}
        </div>
    </div>
</x-app-layout>