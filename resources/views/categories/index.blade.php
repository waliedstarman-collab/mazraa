<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">إدارة فئات المصروفات</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-3">{{ session('success') }}</div>
            @endif

            <div class="bg-white rounded-lg shadow p-4">
                <h3 class="font-bold text-gray-800 mb-3">إضافة فئة جديدة</h3>
                <form action="{{ route('categories.store') }}" method="POST" class="flex flex-col md:flex-row gap-3 items-end">
                    @csrf
                    <div class="flex-1 w-full">
                        <label class="block text-xs text-gray-500 mb-1">اسم الفئة</label>
                        <input type="text" name="name" required placeholder="مثال: أسمدة، بذور، أجور" class="w-full border-gray-300 rounded text-sm">
                    </div>
                    <div class="w-full md:w-48">
                        <label class="block text-xs text-gray-500 mb-1">النوع</label>
                        <select name="type" required class="w-full border-gray-300 rounded text-sm">
                            <option value="season">موسم زراعي</option>
                            <option value="capital">تأسيس واستصلاح</option>
                        </select>
                    </div>
                    <button class="w-full md:w-auto px-6 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">إضافة</button>
                </form>
            </div>

            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-right">اسم الفئة</th>
                            <th class="px-4 py-3 text-right">النوع</th>
                            <th class="px-4 py-3 text-right">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($categories as $cat)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <form action="{{ route('categories.update', $cat) }}" method="POST" class="flex gap-2 items-center">
                                        @csrf @method('PUT')
                                        <input type="text" name="name" value="{{ $cat->name }}" class="border-gray-300 rounded text-xs w-48">
                                </td>
                                <td class="px-4 py-3">
                                        <select name="type" class="border-gray-300 rounded text-xs">
                                            <option value="season" @selected($cat->type === 'season')>موسم</option>
                                            <option value="capital" @selected($cat->type === 'capital')>تأسيس</option>
                                        </select>
                                </td>
                                <td class="px-4 py-3 flex gap-2">
                                        <button class="text-indigo-600 hover:underline text-xs font-bold">حفظ</button>
                                    </form>
                                    <form action="{{ route('categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('حذف الفئة؟')" class="inline">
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