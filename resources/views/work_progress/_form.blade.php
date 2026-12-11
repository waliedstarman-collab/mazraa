@php $prog = $work_progress ?? null; @endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm text-gray-700 mb-1">التاريخ *</label>
        <input type="date" name="progress_date" required value="{{ old('progress_date', $prog?->progress_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="w-full border-gray-300 rounded">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">المرحلة *</label>
        <input type="text" name="phase" required value="{{ old('phase', $prog?->phase) }}" class="w-full border-gray-300 rounded" placeholder="مثال: تسوية، شبكة ري، زراعة">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm text-gray-700 mb-1">عنوان التطور *</label>
        <input type="text" name="title" required value="{{ old('title', $prog?->title) }}" class="w-full border-gray-300 rounded" placeholder="مثال: الانتهاء من حرث القطاع الشمالي">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">نسبة الإنجاز ({{ old('progress_percent', $prog?->progress_percent ?? 0) }}%) *</label>
        <input type="range" name="progress_percent" min="0" max="100" step="5" value="{{ old('progress_percent', $prog?->progress_percent ?? 0) }}" class="w-full" oninput="this.previousElementSibling.innerText = 'نسبة الإنجاز (' + this.value + '%) *'">
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">الحالة *</label>
        <select name="status" required class="w-full border-gray-300 rounded">
            <option value="planned" @selected(old('status', $prog?->status)==='planned')>مخطط له</option>
            <option value="in_progress" @selected(old('status', $prog?->status)==='in_progress')>قيد التنفيذ</option>
            <option value="done" @selected(old('status', $prog?->status)==='done')>مكتمل</option>
            <option value="paused" @selected(old('status', $prog?->status)==='paused')>متوقف مؤقتاً</option>
        </select>
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">القطاع / المحصول (اختياري)</label>
        <select name="sector_id" class="w-full border-gray-300 rounded">
            <option value="">— عام —</option>
            @foreach($sectors as $s)
                <option value="{{ $s->id }}" @selected(old('sector_id', $prog?->sector_id)===$s->id)>{{ $s->crop_name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm text-gray-700 mb-1">الموسم (اختياري)</label>
        <select name="season_id" class="w-full border-gray-300 rounded">
            <option value="">—</option>
            @foreach($seasons as $s)
                <option value="{{ $s->id }}" @selected(old('season_id', $prog?->season_id)===$s->id)>{{ $s->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm text-gray-700 mb-1">تفاصيل إضافية</label>
        <textarea name="description" rows="3" class="w-full border-gray-300 rounded">{{ old('description', $prog?->description) }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm text-gray-700 mb-1">صور التطور (اختياري)</label>
        <input type="file" name="attachments[]" multiple accept="image/*,application/pdf" class="w-full border-gray-300 rounded text-sm">
        @if($prog && $prog->attachments->count())
            <div class="mt-2 space-y-1">
                <div class="text-sm text-gray-500">المرفقات الحالية:</div>
                @foreach($prog->attachments as $att)
                    <div class="flex items-center gap-2 text-sm">
                        <a href="{{ Storage::url($att->file_path) }}" target="_blank" class="text-indigo-600 hover:underline">{{ $att->file_name }}</a>
                        <form action="{{ route('work-progress.attachments.destroy', $att) }}" method="POST" onsubmit="return confirm('حذف المرفق؟')" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-red-600 text-xs hover:underline">حذف</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>