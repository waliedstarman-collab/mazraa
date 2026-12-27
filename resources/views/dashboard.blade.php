<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">لوحة التحكم</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($activeSeason)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <span class="text-blue-800">الموسم النشط: <strong>{{ $activeSeason->name }}</strong> ({{ $activeSeason->start_date->format('Y-m-d') }} → {{ $activeSeason->end_date->format('Y-m-d') }})</span>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-sm text-gray-500">مصروفات التأسيس</div>
                    <div class="text-2xl font-bold text-yellow-700 mt-2">{{ number_format($totalCapital, 0) }} <span class="text-sm">أوقية</span></div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-sm text-gray-500">مصروفات الموسم</div>
                    <div class="text-2xl font-bold text-blue-700 mt-2">{{ number_format($totalSeason, 0) }} <span class="text-sm">أوقية</span></div>
                </div>
                <x-bank-balance-widget />
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-sm text-gray-500">الإيرادات</div>
                    <div class="text-2xl font-bold text-green-600 mt-2">{{ number_format($totalRevenue, 0) }} <span class="text-sm">أوقية</span></div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-sm text-gray-500">عدد المصروفات</div>
                    <div class="text-2xl font-bold text-gray-900 mt-2">{{ $expensesCount }}</div>
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <a href="{{ route('expenses.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">عرض المصروفات</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('expenses.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 text-sm">+ إضافة مصروف جديد</a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>