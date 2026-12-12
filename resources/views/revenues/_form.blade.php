@php $rev = $revenue ?? null; @endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm text-gray-700 mb-1">النوع *</label>
        <select name="type" required class="w-full border-gray-300 rounded">
            <option value="crop_sale" @selected(old('type', $rev?->type)==='crop_sale')>بيع محصول</option>
            <option value="other" @selected(old('type', $rev?->type)==='other')>أخرى</option>
        </select>
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">التاريخ *</label>
        <input type="date" name="revenue_date" required value="{{ old('revenue_date', $rev?->revenue_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="w-full border-gray-300 rounded">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm text-gray-700 mb-1">البيان *</label>
        <input type="text" name="description" required value="{{ old('description', $rev?->description) }}" class="w-full border-gray-300 rounded" placeholder="مثال: بيع محصول قمح">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">المبلغ (أوقية) *</label>
        <input type="number" step="0.01" name="amount" required value="{{ old('amount', $rev?->amount) }}" class="w-full border-gray-300 rounded">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">العميل (اختياري)</label>
        <input type="text" name="customer_name" value="{{ old('customer_name', $rev?->customer_name) }}" class="w-full border-gray-300 rounded">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">طريقة الاستلام *</label>
        <select name="payment_method" required class="w-full border-gray-300 rounded">
            <option value="cash" @selected(old('payment_method', $rev?->payment_method)==='cash')>نقدي</option>
            <option value="bank" @selected(old('payment_method', $rev?->payment_method)==='bank')>بنكي</option>
            <option value="credit" @selected(old('payment_method', $rev?->payment_method)==='credit')>آجل</option>
        </select>
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">الموسم (اختياري)</label>
        <select name="season_id" class="w-full border-gray-300 rounded">
            <option value="">—</option>
            @foreach($seasons as $s)
                <option value="{{ $s->id }}" @selected(old('season_id', $rev?->season_id)===$s->id)>{{ $s->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_received" value="1" @checked(old('is_received', $rev?->is_received ?? true))>
            <span class="text-sm text-gray-700">تم الاستلام بالكامل</span>
        </label>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm text-gray-700 mb-1">ملاحظات (اختياري)</label>
        <textarea name="notes" rows="2" class="w-full border-gray-300 rounded">{{ old('notes', $rev?->notes) }}</textarea>
    </div>
    @if(!$rev)
        <div class="md:col-span-2 bg-gray-50 border border-gray-200 p-3 rounded">
        <h4 class="font-bold text-sm text-gray-800 mb-2">ربط تلقائي بالمخزن (إذا كان بيع محصول)</h4>
        <p class="text-xs text-gray-500 mb-2">إذا كنت تبيع محصولاً من المخزن، حدد الصنف والكمية ليتم خصمها من المخزن تلقائياً.</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs text-gray-700 mb-1">اختر الصنف</label>
                <select name="inventory_item_id" class="w-full border-gray-300 rounded text-sm">
                    <option value="">— لا يوجد (إيراد عادي) —</option>
                    @foreach($inventoryItems ?? [] as $item)
                        <option value="{{ $item->id }}">{{ $item->name }} (الرصيد: {{ $item->current_quantity }} {{ $item->unit }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-700 mb-1">الكمية المباعة</label>
                <input type="number" step="0.001" name="inventory_quantity" class="w-full border-gray-300 rounded text-sm" placeholder="مثال: 50">
            </div>
        </div>
    </div>
    @endif
    <div class="md:col-span-2">
        <label class="block text-sm text-gray-700 mb-1">مرفقات (اختياري)</label>
        <input type="file" name="attachments[]" multiple accept="image/*,application/pdf" class="w-full border-gray-300 rounded text-sm">
    </div>
</div>