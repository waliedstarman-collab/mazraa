@php $asset = $asset ?? null; @endphp
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="block text-sm text-gray-700 mb-1">اسم الأصل / المعدة *</label>
        <input type="text" name="name" required value="{{ old('name', $asset?->name) }}" class="w-full border-gray-300 rounded" placeholder="مثال: تراكتور، موتور ماء">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">الفئة (اختياري)</label>
        <input type="text" name="category" value="{{ old('category', $asset?->category) }}" class="w-full border-gray-300 rounded" placeholder="سيارات، معدات ري، إلخ">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">الرقم التسلسلي (اختياري)</label>
        <input type="text" name="serial_number" value="{{ old('serial_number', $asset?->serial_number) }}" class="w-full border-gray-300 rounded">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">تاريخ الشراء *</label>
        <input type="date" name="purchase_date" required value="{{ old('purchase_date', $asset?->purchase_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="w-full border-gray-300 rounded">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">تكلفة الشراء (أوقية) *</label>
        <input type="number" step="0.01" name="purchase_cost" required value="{{ old('purchase_cost', $asset?->purchase_cost) }}" class="w-full border-gray-300 rounded">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">الحالة *</label>
        <select name="status" required class="w-full border-gray-300 rounded">
            <option value="active" @selected(old('status', $asset?->status)==='active')>يعمل</option>
            <option value="maintenance" @selected(old('status', $asset?->status)==='maintenance')>تحت الصيانة</option>
            <option value="sold" @selected(old('status', $asset?->status)==='sold')>مُباع</option>
            <option value="scrapped" @selected(old('status', $asset?->status)==='scrapped')>تالف / مكهرب</option>
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm text-gray-700 mb-1">ملاحظات</label>
        <textarea name="notes" rows="2" class="w-full border-gray-300 rounded">{{ old('notes', $asset?->notes) }}</textarea>
    </div>
</div>