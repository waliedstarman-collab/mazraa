<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">إدارة القطاعات (المحاصيل)</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-3">{{ session('success') }}</div>
            @endif

            <div class="bg-white rounded-lg shadow p-4">
                <h3 class="font-bold text-gray-800 mb-3">إضافة قطاع / محصول جديد</h3>
                <form action="{{ route('sectors.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                    @csrf
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">اسم المحصول</label>
                        <input type="text" name="crop_name" required placeholder="مثال: قمح، ذرة" class="w-full border-gray-300 rounded text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">المساحة (هكتار)</label>
                        <input type="number" step="0.01" name="area_hectares" required class="w-full border-gray-300 rounded text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">الموسم</label>
                        <select name="season_id" required class="w-full border-gray-300 rounded text-sm">
                            @foreach($seasons as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="px-6 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700 h-10">إضافة</button>
                </form>
            </div>

            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-right">اسم المحصول</th>
                            <th class="px-4 py-3 text-right">المساحة (هكتار)</th>
                            <th class="px-4 py-3 text-right">الموسم</th>
                            <th class="px-4 py-3 text-right">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($sectors as $sector)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <form action="{{ route('sectors.update', $sector) }}" method="POST" class="flex flex-col md:flex-row gap-2 items-center">
                                        @csrf @method('PUT')
                                        <input type="text" name="crop_name" value="{{ $sector->crop_name }}" class="border-gray-300 rounded text-xs w-32">
                                </td>
                                <td class="px-4 py-3">
                                        <input type="number" step="0.01" name="area_hectares" value="{{ $sector->area_hectares }}" class="border-gray-300 rounded text-xs w-20">
                                </td>
                                <td class="px-4 py-3">
                                        <select name="season_id" class="border-gray-300 rounded text-xs w-32">
                                            @foreach($seasons as $s)
                                                <option value="{{ $s->id }}" @selected($sector->season_id === $s->id)>{{ $s->name }}</option>
                                            @endforeach
                                        </select>
                                </td>
                                <td class="px-4 py-3 flex gap-2">
                                        <button class="text-indigo-600 hover:underline text-xs font-bold">حفظ</button>
                                    </form>
                                    <form action="{{ route('sectors.destroy', $sector) }}" method="POST" onsubmit="return confirm('حذف القطاع؟')" class="inline">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:underline text-xs">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>