@php $worker = $worker ?? null; @endphp
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="block text-sm text-gray-700 mb-1">اسم العامل *</label>
        <input type="text" name="name" required value="{{ old('name', $worker?->name) }}" class="w-full border-gray-300 rounded">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">رقم الهاتف</label>
        <input type="text" name="phone" value="{{ old('phone', $worker?->phone) }}" class="w-full border-gray-300 rounded">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">الوظيفة</label>
        <input type="text" name="job_title" value="{{ old('job_title', $worker?->job_title) }}" class="w-full border-gray-300 rounded" placeholder="عامل، سائق، حارس...">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">الراتب الشهري (أوقية) *</label>
        <input type="number" step="0.01" name="monthly_salary" required value="{{ old('monthly_salary', $worker?->monthly_salary) }}" class="w-full border-gray-300 rounded">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">تاريخ الانضمام *</label>
        <input type="date" name="joining_date" required value="{{ old('joining_date', $worker?->joining_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="w-full border-gray-300 rounded">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">تاريخ المغادرة (إن وجد)</label>
        <input type="date" name="leaving_date" value="{{ old('leaving_date', $worker?->leaving_date?->format('Y-m-d')) }}" class="w-full border-gray-300 rounded">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">الحالة *</label>
        <select name="status" required class="w-full border-gray-300 rounded">
            <option value="active" @selected(old('status', $worker?->status)==='active')>على رأس العمل</option>
            <option value="inactive" @selected(old('status', $worker?->status)==='inactive')>غادر العمل</option>
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm text-gray-700 mb-1">ملاحظات</label>
        <textarea name="notes" rows="2" class="w-full border-gray-300 rounded">{{ old('notes', $worker?->notes) }}</textarea>
    </div>
</div>