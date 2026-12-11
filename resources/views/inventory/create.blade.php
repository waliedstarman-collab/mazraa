<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">إضافة صنف جديد للمخزن</h2></x-slot>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('inventory.store') }}" method="POST" class="bg-white rounded-lg shadow p-6 space-y-4">
                @csrf
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-800 rounded p-3 text-sm"><ul class="list-disc pr-5">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul></div>
                @endif
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm text-gray-700 mb-1">اسم الصنف *</label>
                        <input type="text" name="name" required class="w-full border-gray-300 rounded" placeholder="مثال: بذور قمح، سماد يوريا">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700 mb-1">الفئة *</label>
                        <input type="text" name="category" required class="w-full border-gray-300 rounded" placeholder="بذور، أسمدة، علف...">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700 mb-1">وحدة القياس *</label>
                        <input type="text" name="unit" required class="w-full border-gray-300 rounded" placeholder="كجم، لتر، شيكارة...">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm text-red-600 mb-1">الحد الأدنى للتنبيه (عندما يصل المخزون لهذا الرقم سيظهر تنبيه)</label>
                        <input type="number" step="0.001" name="min_quantity" required value="0" class="w-full border-gray-300 rounded">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm text-gray-700 mb-1">ملاحظات</label>
                        <textarea name="notes" rows="2" class="w-full border-gray-300 rounded"></textarea>
                    </div>
                </div>
                <div class="flex gap-3 pt-4 border-t">
                    <button class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">حفظ الصنف</button>
                    <a href="{{ route('inventory.index') }}" class="px-6 py-2 bg-gray-200 rounded-md">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>