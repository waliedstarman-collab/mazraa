@php $exp = $expense ?? null; @endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm text-gray-700 mb-1">النوع *</label>
        <select name="type" required class="w-full border-gray-300 rounded">
            <option value="capital" @selected(old('type', $exp?->type)==='capital')>تأسيس واستصلاح</option>
            <option value="season" @selected(old('type', $exp?->type)==='season')>موسم زراعي</option>
        </select>
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">الفئة *</label>
        <select name="expense_category_id" required class="w-full border-gray-300 rounded">
            @foreach($categories as $type => $cats)
                <optgroup label="{{ $type === 'capital' ? 'تأسيس' : 'موسم' }}">
                    @foreach($cats as $c)
                        <option value="{{ $c->id }}" @selected(old('expense_category_id', $exp?->expense_category_id)===$c->id)>{{ $c->name }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">التاريخ *</label>
        <input type="date" name="expense_date" required value="{{ old('expense_date', $exp?->expense_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="w-full border-gray-300 rounded">
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">المبلغ (أوقية) *</label>
        <input type="number" step="0.01" name="amount" required value="{{ old('amount', $exp?->amount) }}" class="w-full border-gray-300 rounded">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm text-gray-700 mb-1">البيان *</label>
        <input type="text" name="description" required value="{{ old('description', $exp?->description) }}" class="w-full border-gray-300 rounded" placeholder="مثال: شراء بذور قمح">
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">المورد (اختياري)</label>
        <input type="text" name="vendor_name" value="{{ old('vendor_name', $exp?->vendor_name) }}" class="w-full border-gray-300 rounded">
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">رقم الفاتورة (اختياري)</label>
        <input type="text" name="invoice_number" value="{{ old('invoice_number', $exp?->invoice_number) }}" class="w-full border-gray-300 rounded">
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">طريقة الدفع *</label>
        <select name="payment_method" required class="w-full border-gray-300 rounded">
            <option value="cash" @selected(old('payment_method', $exp?->payment_method)==='cash')>نقدي</option>
            <option value="bank" @selected(old('payment_method', $exp?->payment_method)==='bank')>بنكي</option>
            <option value="credit" @selected(old('payment_method', $exp?->payment_method)==='credit')>آجل</option>
        </select>
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">الموسم (اختياري)</label>
        <select name="season_id" class="w-full border-gray-300 rounded">
            <option value="">—</option>
            @foreach($seasons as $s)
                <option value="{{ $s->id }}" @selected(old('season_id', $exp?->season_id)===$s->id)>{{ $s->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-2">
        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_paid" value="1" @checked(old('is_paid', $exp?->is_paid ?? true))>
            <span class="text-sm text-gray-700">مدفوع بالكامل</span>
        </label>
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm text-gray-700 mb-1">ملاحظات (اختياري)</label>
        <textarea name="notes" rows="2" class="w-full border-gray-300 rounded">{{ old('notes', $exp?->notes) }}</textarea>
    </div>

    <!-- ربط تلقائي بالمخزن (تم نقله للمكان الصحيح) -->
    @if(!$exp) <!-- نظهره فقط عند الإضافة لتجنب مشاكل التعديل حالياً -->
    <div class="md:col-span-2 bg-gray-50 border border-gray-200 p-3 rounded">
        <h4 class="font-bold text-sm text-gray-800 mb-2">ربط تلقائي بالمخزن (اختياري)</h4>
        <p class="text-xs text-gray-500 mb-2">إذا كان هذا المصروف هو شراء بضاعة للمخزن، حدد الصنف والكمية ليتم إضافتها للمخزن تلقائياً.</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs text-gray-700 mb-1">اختر الصنف</label>
                <select name="inventory_item_id" class="w-full border-gray-300 rounded text-sm">
                    <option value="">— لا يوجد (مصروف عادي) —</option>
                    @foreach($inventoryItems ?? [] as $item)
                        <option value="{{ $item->id }}">{{ $item->name }} ({{ $item->unit }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-700 mb-1">الكمية المشتراة</label>
                <input type="number" step="0.001" name="inventory_quantity" class="w-full border-gray-300 rounded text-sm" placeholder="مثال: 50">
            </div>
        </div>
    </div>
    @endif

    <div class="md:col-span-2">
        <label class="block text-sm text-gray-700 mb-1">مرفقات الفاتورة (اختياري - صور أو PDF)</label>
        <input type="file" name="attachments[]" multiple accept="image/*,application/pdf" class="w-full border-gray-300 rounded text-sm">
        @if($exp && $exp->attachments->count())
            <div class="mt-2 space-y-1">
                <div class="text-sm text-gray-500">المرفقات الحالية:</div>
                @foreach($exp->attachments as $att)
                    <div class="flex items-center gap-2 text-sm">
                        <a href="{{ Storage::url($att->file_path) }}" target="_blank" class="text-indigo-600 hover:underline">{{ $att->file_name }}</a>
                        <form action="{{ route('attachments.destroy', $att) }}" method="POST" onsubmit="return confirm('حذف المرفق؟')" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-red-600 text-xs hover:underline">حذف</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>