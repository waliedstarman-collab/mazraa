<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">العمال</h2>
            <div class="flex gap-2">
                <a href="{{ route('workers.export') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 text-sm">📥 تصدير Excel</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('workers.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">+ إضافة عامل</a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded p-3">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="text-sm text-blue-700">العمال على رأس العمل</div>
                    <div class="text-xl font-bold text-blue-900">{{ $activeCount }} عامل</div>
                </div>
                <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-4">
                    <div class="text-sm text-indigo-700">إجمالي الرواتب الشهرية</div>
                    <div class="text-xl font-bold text-indigo-900">{{ number_format($totalSalaries, 0) }} أوقية</div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-right">الاسم</th>
                            <th class="px-4 py-3 text-right">الوظيفة</th>
                            <th class="px-4 py-3 text-right">تاريخ الانضمام</th>
                            <th class="px-4 py-3 text-right">الراتب الشهري</th>
                            <th class="px-4 py-3 text-right">الحالة</th>
                            <th class="px-4 py-3 text-right">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($workers as $worker)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-semibold text-gray-900">{{ $worker->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $worker->job_title ?: '—' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $worker->joining_date->format('Y-m-d') }}</td>
                                <td class="px-4 py-3 font-semibold text-indigo-700">{{ number_format($worker->monthly_salary, 2) }} <span class="text-xs text-gray-500">أوقية</span></td>
                                <td class="px-4 py-3">
                                    @if($worker->status === 'active')
                                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded">نشط</span>
                                    @else
                                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded">غادر</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-3">
                                        <a href="{{ route('workers.show', $worker) }}" class="text-emerald-600 hover:underline text-xs font-bold">كشف الحساب</a>
                                        
                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('workers.edit', $worker) }}" class="text-indigo-600 hover:underline text-xs">تعديل</a>
                                            <form action="{{ route('workers.destroy', $worker) }}" method="POST" onsubmit="return confirm('حذف العامل؟')" class="inline">
                                                @csrf @method('DELETE')
                                                <button class="text-red-600 hover:underline text-xs">حذف</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-12 text-center text-gray-500">لا يوجد عمال مسجلون بعد</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4">
                {{ $workers->links() }}
            </div>
        </div>
    </div>
</x-app-layout>