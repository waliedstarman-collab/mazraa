<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">تفاصيل المصروف والفاتورة</h2>
            <a href="{{ route('expenses.index') }}" class="text-sm text-gray-600 hover:underline">← العودة للمصروفات</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-3">{{ session('success') }}</div>
            @endif

            <!-- بطاقة الملخص -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b pb-4 mb-4">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $expense->description }}</h3>
                        <div class="text-sm text-gray-500 mt-1">
                            التاريخ: {{ $expense->expense_date->format('Y-m-d') }}
                        </div>
                    </div>
                    <div class="text-left md:text-right">
                        <div class="text-sm text-gray-500">المبلغ</div>
                        <div class="text-3xl font-bold text-indigo-700">{{ number_format($expense->amount, 2) }} <span class="text-base">أوقية</span></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500">النوع:</span>
                        <span class="font-bold {{ $expense->type === 'capital' ? 'text-yellow-700' : 'text-blue-700' }}">
                            {{ $expense->type === 'capital' ? 'تأسيس واستصلاح' : 'موسم زراعي' }}
                        </span>
                    </div>
                    <div>
                        <span class="text-gray-500">الفئة:</span>
                        <span class="font-semibold">{{ $expense->category?->name ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">المورد:</span>
                        <span>{{ $expense->vendor_name ?: '—' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">رقم الفاتورة:</span>
                        <span>{{ $expense->invoice_number ?: '—' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">طريقة الدفع:</span>
                        <span>
                            {{ $expense->payment_method === 'cash' ? 'نقدي' : ($expense->payment_method === 'bank' ? 'بنكي' : 'آجل') }}
                        </span>
                    </div>
                    <div>
                        <span class="text-gray-500">الحالة:</span>
                        <span class="{{ $expense->is_paid ? 'text-green-700 font-bold' : 'text-red-700 font-bold' }}">
                            {{ $expense->is_paid ? 'مدفوع' : 'آجل' }}
                        </span>
                    </div>
                    @if($expense->season)
                        <div>
                            <span class="text-gray-500">الموسم:</span>
                            <span>{{ $expense->season->name }}</span>
                        </div>
                    @endif
                    @if($expense->sector)
                        <div>
                            <span class="text-gray-500">القطاع / المحصول:</span>
                            <span>{{ $expense->sector->crop_name }}</span>
                        </div>
                    @endif
                    @if($expense->notes)
                        <div class="md:col-span-2 bg-gray-50 p-3 rounded">
                            <span class="text-gray-500 block mb-1">ملاحظات:</span>
                            <p class="text-gray-800">{{ $expense->notes }}</p>
                        </div>
                    @endif
                </div>

                @if(auth()->user()->isAdmin())
                    <div class="flex gap-3 pt-6 mt-6 border-t">
                        <a href="{{ route('expenses.edit', $expense) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">تعديل المصروف</a>
                        <form action="{{ route('expenses.destroy', $expense) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                            @csrf @method('DELETE')
                            <button class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm">حذف المصروف</button>
                        </form>
                    </div>
                @endif
            </div>

            <!-- قسم صور ومرفقات الفاتورة -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">📎 الفاتورة والمرفقات</h3>

                @if($expense->attachments->count() > 0)
                    <div class="space-y-8">
                        @foreach($expense->attachments as $att)
                            @php
                                $isImage = \Illuminate\Support\Str::startsWith($att->mime_type, 'image/');
                                $url = asset('storage/' . $att->file_path);
                            @endphp

                            <div class="border rounded-lg p-4 bg-gray-50">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <div class="text-sm font-semibold text-gray-700">{{ $att->file_name }}</div>
                                    <div class="flex gap-3 items-center">
                                        <a href="{{ $url }}" target="_blank" class="text-indigo-600 hover:underline text-sm font-bold">🔍 فتح في تبويب جديد</a>
                                        @if(auth()->user()->isAdmin())
                                            <form action="{{ route('attachments.destroy', $att) }}" method="POST" onsubmit="return confirm('حذف هذا المرفق؟')">
                                                @csrf @method('DELETE')
                                                <button class="text-red-600 hover:underline text-xs">حذف المرفق</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>

                                @if($isImage)
                                    <div class="flex justify-center bg-white rounded border p-2">
                                        <a href="{{ $url }}" target="_blank">
                                            <img src="{{ $url }}" alt="{{ $att->file_name }}" class="max-w-full h-auto rounded shadow-sm" style="max-height: 80vh;">
                                        </a>
                                    </div>
                                @elseif($att->mime_type === 'application/pdf')
                                    <div class="w-full bg-white rounded border" style="height: 600px;">
                                        <iframe src="{{ $url }}" class="w-full h-full rounded" frameborder="0"></iframe>
                                    </div>
                                @else
                                    <div class="text-sm text-gray-500 p-4 text-center">
                                        نوع الملف غير مدعوم للعرض المباشر. <a href="{{ $url }}" target="_blank" class="text-indigo-600 underline">اضغط هنا لتحميله</a>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-gray-400 py-8">
                        لا توجد صورة فاتورة أو مرفقات لهذا المصروف.
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>