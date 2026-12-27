<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">تفاصيل التحويل البنكي</h2>
            <a href="{{ route('bank-transfers.index') }}" class="text-sm text-gray-600 hover:underline">← العودة للتحويلات</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b pb-4 mb-4">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $bankTransfer->reference_number ?: 'تحويل بنكي' }}</h3>
                        <div class="text-sm text-gray-500 mt-1">التاريخ: {{ $bankTransfer->transfer_date->format('Y-m-d') }}</div>
                    </div>
                    <div class="text-left md:text-right">
                        <div class="text-sm text-gray-500">المبلغ</div>
                        <div class="text-3xl font-bold text-indigo-700">{{ number_format($bankTransfer->amount, 2) }} <span class="text-base">أوقية</span></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><span class="text-gray-500">المالك:</span> <span class="font-semibold">{{ $bankTransfer->owner?->name ?? '—' }}</span></div>
                    <div><span class="text-gray-500">الموسم:</span> <span>{{ $bankTransfer->season?->name ?? '—' }}</span></div>
                    <div><span class="text-gray-500">أضيف بواسطة:</span> <span>{{ $bankTransfer->creator?->name ?? '—' }}</span></div>
                    @if($bankTransfer->notes)
                        <div class="md:col-span-2 bg-gray-50 p-3 rounded">
                            <span class="text-gray-500 block mb-1">ملاحظات:</span>
                            <p class="text-gray-800">{{ $bankTransfer->notes }}</p>
                        </div>
                    @endif
                </div>

                <div class="flex gap-3 pt-6 mt-6 border-t">
                    <a href="{{ route('bank-transfers.edit', $bankTransfer) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">تعديل</a>
                    @if(auth()->user()->isAdmin())
                        <form action="{{ route('bank-transfers.destroy', $bankTransfer) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                            @csrf @method('DELETE')
                            <button class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm">حذف</button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">📎 صورة التحويل</h3>
                @if($bankTransfer->attachment_url)
                    <div class="flex justify-center bg-gray-50 rounded border p-2">
                        <a href="{{ $bankTransfer->attachment_url }}" target="_blank">
                            <img src="{{ $bankTransfer->attachment_url }}" class="max-w-full rounded shadow-sm" style="max-height: 80vh;">
                        </a>
                    </div>
                @else
                    <div class="text-center text-gray-400 py-8">لا توجد صورة مرفقة لهذا التحويل.</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>