<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">تعديل بيانات العامل</h2></x-slot>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('workers.update', $worker) }}" method="POST" class="bg-white rounded-lg shadow p-6 space-y-4">
                @csrf @method('PUT')
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-800 rounded p-3 text-sm">
                        <ul class="list-disc pr-5">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
                    </div>
                @endif
                @include('workers._form', ['worker' => $worker])
                <div class="flex gap-3 pt-4 border-t">
                    <button class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">تحديث</button>
                    <a href="{{ route('workers.index') }}" class="px-6 py-2 bg-gray-200 rounded-md">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout><x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">تعديل بيانات العامل</h2></x-slot>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('workers.update', $worker) }}" method="POST" class="bg-white rounded-lg shadow p-6 space-y-4">
                @csrf @method('PUT')
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-800 rounded p-3 text-sm">
                        <ul class="list-disc pr-5">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
                    </div>
                @endif
                @include('workers._form', ['worker' => $worker])
                <div class="flex gap-3 pt-4 border-t">
                    <button class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">تحديث</button>
                    <a href="{{ route('workers.index') }}" class="px-6 py-2 bg-gray-200 rounded-md">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>