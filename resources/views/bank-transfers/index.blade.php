<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">التحويلات البنكية</h2>
            <div class="flex gap-2">
                <a href="{{ route('bank-transfers.export', request()->only(['owner_id','season_id'])) }}"
                   class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 text-sm">⬇ تصدير Excel</a>
                <a href="{{ route('bank-transfers.create') }}"
                   class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">+ إضافة تحويل</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-3">{{ session('success') }}</div>
            @endif

            @php
                if ($difference == 0) {
                    $card = 'bg-gray-50 border-gray-300 text-gray-800';
                    $label = '✅ متعادل — التحويلات تساوي المصروفات';
                } elseif ($difference < 0) {
                    $card = 'bg-red-50 border-red-300 text-red-800';
                    $label = '⚠️ المصروفات أكثر من التحويلات';
                } else {
                    $card = 'bg-green-50 border-green-300 text-green-800';
                    $label = '✅ التحويلات أكثر من المصروفات';
                }
            @endphp

            <div class="rounded-lg border-2 {{ $card }} p-6">
                <h3 class="text-lg font-bold mb-4">{{ $label }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <div class="text-sm opacity-75">إجمالي التحويلات</div>
                        <div class="text-2xl font-bold">{{ number_format($totalTransfers, 2) }} MRU</div>
                    </div>
                    <div>
                        <div class="text-sm opacity-75">إجمالي المصروفات</div>
                        <div class="text-2xl font-bold">{{ number_format($totalExpenses, 2) }} MRU</div>
                    </div>
                    <div>
                        <div class="text-sm opacity-75">الفرق (تحويلات − مصروفات)</div>
                        <div class="text-2xl font-bold">{{ number_format($difference, 2) }} MRU</div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-bold mb-3">إجمالي التحويلات لكل مالك</h3>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="text-right p-2">المالك</th>
                            <th class="text-right p-2">إجمالي تحويلاته</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($perOwner as $row)
                            <tr class="border-b">
                                <td class="p-2">{{ $row['owner']->name }}</td>
                                <td class="p-2">{{ number_format($row['total'], 2) }} MRU</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-right p-3">التاريخ</th>
                            <th class="text-right p-3">المالك</th>
                            <th class="text-right p-3">المبلغ</th>
                            <th class="text-right p-3">المرجع</th>
                            <th class="text-right p-3">الصورة</th>
                            <th class="text-right p-3">ملاحظات</th>
                            <th class="text-right p-3">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transfers as $t)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3">{{ $t->transfer_date->format('Y-m-d') }}</td>
                                <td class="p-3">{{ $t->owner->name ?? '—' }}</td>
                                <td class="p-3 font-semibold">{{ number_format($t->amount, 2) }} MRU</td>
                                <td class="p-3">{{ $t->reference_number ?? '—' }}</td>
                                <td class="p-3">
                                    @if($t->attachment_url)
                                        <a href="{{ $t->attachment_url }}" target="_blank">
                                            <img src="{{ $t->attachment_url }}" class="w-12 h-12 object-cover rounded border">
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="p-3">{{ \Str::limit($t->notes, 40) }}</td>
                                <td class="p-3 whitespace-nowrap">
                                    <a href="{{ route('bank-transfers.show', $t) }}" class="text-gray-600 ml-2">عرض</a>
                                    <a href="{{ route('bank-transfers.edit', $t) }}" class="text-indigo-600 ml-2">تعديل</a>
                                    @if(auth()->user()->isAdmin())
                                        <form action="{{ route('bank-transfers.destroy', $t) }}" method="POST" class="inline" onsubmit="return confirm('حذف التحويل؟')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-600">حذف</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="p-6 text-center text-gray-500">لا توجد تحويلات بعد</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $transfers->links() }}</div>
        </div>
    </div>
</x-app-layout>