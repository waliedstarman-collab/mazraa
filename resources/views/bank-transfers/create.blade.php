<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">إضافة تحويل بنكي</h2>
            <a href="{{ route('bank-transfers.index') }}" class="text-sm text-gray-600 hover:underline">← العودة للتحويلات</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('bank-transfers.store') }}" method="POST" enctype="multipart/form-data"
                  class="bg-white rounded-lg shadow p-6 space-y-4">
                @csrf
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-800 rounded p-3 text-sm">
                        <ul class="list-disc pr-5">
                            @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                        </ul>
                    </div>
                @endif

                @if(auth()->user()->isAdmin())
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">المالك</label>
                        <select name="owner_id" required class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">— اختر المالك —</option>
                            @foreach($owners as $o)
                                <option value="{{ $o->id }}" @selected(old('owner_id', $selectedOwnerId) == $o->id)>
                                    {{ $o->name }} ({{ $o->role === 'admin' ? 'مشرف' : 'مالك' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div class="bg-gray-50 p-3 rounded text-sm text-gray-700">
                        التحويل سيُسجَّل باسم: <strong>{{ auth()->user()->name }}</strong>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">تاريخ التحويل</label>
                        <input type="date" name="transfer_date" value="{{ old('transfer_date', date('Y-m-d')) }}" required
                               class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">المبلغ (MRU)</label>
                        <input type="number" step="0.01" min="0.01" name="amount" value="{{ old('amount') }}" required
                               class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">رقم المرجع البنكي (اختياري)</label>
                    <input type="text" name="reference_number" value="{{ old('reference_number') }}"
                           class="w-full border-gray-300 rounded-md shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">صورة التحويل (اختياري — jpg/png/webp/pdf)</label>
                    <input id="attachment-input" type="file" name="attachment" accept="image/*,.pdf"
                           class="w-full border-gray-300 rounded-md shadow-sm">
                    <p class="text-xs text-gray-500 mt-1">الصور الكبيرة تُضغط تلقائيًا قبل الرفع.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">ملاحظات (اختياري)</label>
                    <textarea name="notes" rows="3" class="w-full border-gray-300 rounded-md shadow-sm">{{ old('notes') }}</textarea>
                </div>

                <div class="flex gap-3 pt-4 border-t">
                    <button class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">حفظ</button>
                    <a href="{{ route('bank-transfers.index') }}" class="px-6 py-2 bg-gray-200 rounded-md">إلغاء</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // ضغط الصور الكبيرة (> 1.5MB) تلقائيًا في المتصفح لتجنب حد PHP
        document.getElementById('attachment-input')?.addEventListener('change', async function (e) {
            const file = e.target.files[0];
            if (!file || !file.type.startsWith('image/') || file.size < 1.5 * 1024 * 1024) return;

            const img = new Image();
            const reader = new FileReader();
            reader.onload = () => { img.src = reader.result; };
            img.onload = () => {
                const canvas = document.createElement('canvas');
                const maxW = 1600;
                const scale = Math.min(1, maxW / img.width);
                canvas.width = img.width * scale;
                canvas.height = img.height * scale;
                canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                canvas.toBlob((blob) => {
                    if (!blob) return;
                    const dt = new DataTransfer();
                    dt.items.add(new File([blob], file.name.replace(/\.[^.]+$/, '.jpg'), { type: 'image/jpeg' }));
                    e.target.files = dt.files;
                }, 'image/jpeg', 0.8);
            };
            reader.readAsDataURL(file);
        });
    </script>
</x-app-layout>