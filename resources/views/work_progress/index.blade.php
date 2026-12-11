<x-app-layout>
          <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">الحالة الفنية وتطور العمل</h2>
            <div class="flex gap-2">
                <a href="{{ route('work-progress.export') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 text-sm">📥 تصدير Excel</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('work-progress.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">+ إضافة تطور</a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-3">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($progress as $prog)
                    <div class="bg-white rounded-lg shadow p-5 border-t-4 {{ $prog->status === 'done' ? 'border-green-500' : ($prog->status === 'in_progress' ? 'border-blue-500' : 'border-gray-400') }}">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-xs font-bold text-gray-500 bg-gray-100 px-2 py-1 rounded">{{ $prog->phase }}</span>
                            <span class="text-xs text-gray-500">{{ $prog->progress_date->format('Y-m-d') }}</span>
                        </div>
                        <h3 class="font-bold text-lg text-gray-900 mb-1">{{ $prog->title }}</h3>
                        @if($prog->sector)
                            <div class="text-sm text-emerald-600 mb-2">🌱 قطاع: {{ $prog->sector->crop_name }}</div>
                        @endif
                        <p class="text-sm text-gray-600 line-clamp-2 mb-3">{{ $prog->description ?: 'لا يوجد وصف' }}</p>
                        
                        <div class="mb-3">
                            <div class="flex justify-between text-xs mb-1">
                                <span>نسبة الإنجاز</span>
                                <span class="font-bold">{{ $prog->progress_percent }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $prog->progress_percent }}%"></div>
                            </div>
                        </div>

                        @if($prog->attachments->count() > 0)
                            <div class="flex gap-2 mb-3 overflow-x-auto py-1">
                                @foreach($prog->attachments as $att)
                                    @if(Str::startsWith($att->mime_type, 'image/'))
                                        <a href="{{ Storage::url($att->file_path) }}" target="_blank">
                                            <img src="{{ Storage::url($att->file_path) }}" class="h-12 w-12 object-cover rounded border">
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        @if(auth()->user()->isAdmin())
                            <div class="flex gap-3 pt-3 border-t mt-3">
                                <a href="{{ route('work-progress.edit', $prog) }}" class="text-indigo-600 hover:underline text-xs">تعديل</a>
                                <form action="{{ route('work-progress.destroy', $prog) }}" method="POST" onsubmit="return confirm('حذف هذا التطور؟')" class="inline">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:underline text-xs">حذف</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="col-span-full bg-white p-8 text-center text-gray-500 rounded-lg shadow">لا توجد تطورات مسجلة بعد</div>
                @endforelse
            </div>
            {{ $progress->links() }}
        </div>
    </div>
</x-app-layout>