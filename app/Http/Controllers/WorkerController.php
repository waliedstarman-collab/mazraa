<?php

namespace App\Http\Controllers;

use App\Models\Worker;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WorkerController extends Controller
{
    public function index()
    {
        $workers = Worker::latest('joining_date')->paginate(15);
        $activeCount = Worker::where('status', 'active')->count();
        $totalSalaries = Worker::where('status', 'active')->sum('monthly_salary');
        
        return view('workers.index', compact('workers', 'activeCount', 'totalSalaries'));
    }

    public function create()
    {
        return view('workers.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateWorker($request);
        $data['client_id'] = (string) Str::ulid();
        Worker::create($data);
        
        return redirect()->route('workers.index')->with('success', 'تم إضافة العامل بنجاح');
    }

    public function edit(Worker $worker)
    {
        return view('workers.edit', compact('worker'));
    }

    public function update(Request $request, Worker $worker)
    {
        $data = $this->validateWorker($request);
        $worker->update($data);
        
        return redirect()->route('workers.index')->with('success', 'تم تحديث بيانات العامل');
    }

    public function destroy(Worker $worker)
    {
        $worker->delete(); // حذف ناعم (Soft Delete)
        return redirect()->route('workers.index')->with('success', 'تم حذف العامل');
    }

        public function show(Worker $worker)
    {
        $worker->load(['advances', 'payments']);
        $unpaidAdvances = $worker->advances->where('is_deducted', false)->sum('amount');
        $totalPaid = $worker->payments->sum('net_paid');
        
        return view('workers.show', compact('worker', 'unpaidAdvances', 'totalPaid'));
    }

    public function storeAdvance(Request $request, Worker $worker)
    {
        $data = $request->validate([
            'advance_date' => 'required|date',
            'amount' => 'required|numeric|min:1',
            'reason' => 'nullable|string|max:255',
        ]);
        
        $data['worker_id'] = $worker->id;
        $data['client_id'] = (string) \Illuminate\Support\Str::ulid();
        \App\Models\WorkerAdvance::create($data);

        return redirect()->route('workers.show', $worker)->with('success', 'تم تسجيل السلفة بنجاح');
    }

    public function destroyAdvance(\App\Models\WorkerAdvance $advance)
    {
        $workerId = $advance->worker_id;
        $advance->delete();
        return redirect()->route('workers.show', $workerId)->with('success', 'تم حذف السلفة');
    }

    public function storePayment(Request $request, Worker $worker)
    {
        $data = $request->validate([
            'payment_month' => 'required|string|size:7', // مثال: 2026-01
            'advances_deducted' => 'nullable|numeric|min:0',
            'other_deductions' => 'nullable|numeric|min:0',
            'bonuses' => 'nullable|numeric|min:0',
            'payment_date' => 'required|date',
        ]);

        $base = $worker->monthly_salary;
        $adv = $data['advances_deducted'] ?? 0;
        $other = $data['other_deductions'] ?? 0;
        $bonus = $data['bonuses'] ?? 0;
        $net = $base - $adv - $other + $bonus;

        \App\Models\WorkerPayment::create([
            'worker_id' => $worker->id,
            'payment_month' => $data['payment_month'],
            'base_salary' => $base,
            'advances_deducted' => $adv,
            'other_deductions' => $other,
            'bonuses' => $bonus,
            'net_paid' => $net,
            'payment_date' => $data['payment_date'],
            'client_id' => (string) \Illuminate\Support\Str::ulid(),
        ]);

        // خصم السلف تلقائياً (من الأقدم للأحدث)
        if ($adv > 0) {
            $remainingToDeduct = $adv;
            $advances = $worker->advances()->where('is_deducted', false)->orderBy('advance_date')->get();
            foreach ($advances as $advance) {
                if ($remainingToDeduct <= 0) break;
                if ($advance->amount <= $remainingToDeduct) {
                    $advance->update(['is_deducted' => true, 'deduction_month' => $data['payment_month']]);
                    $remainingToDeduct -= $advance->amount;
                }
            }
        }

        return redirect()->route('workers.show', $worker)->with('success', 'تم تسجيل الراتب بنجاح');
    }
    
         public function export()
    {
        $workers = Worker::latest('joining_date')->get();
        $filename = 'workers_' . now()->format('Y-m-d_H-i') . '.xls';

        $html = '<html dir="rtl" lang="ar"><head><meta charset="UTF-8"></head><body>';
        $html .= '<table border="1" cellpadding="5" cellspacing="0" style="text-align:right; font-family: Arial;">';
        $html .= '<thead><tr style="background-color:#f3f4f6; font-weight:bold;">
            <th>الاسم</th>
            <th>الوظيفة</th>
            <th>تاريخ الانضمام</th>
            <th>الراتب الشهري (أوقية)</th>
            <th>الحالة</th>
        </tr></thead><tbody>';

        foreach ($workers as $w) {
            $status = $w->status === 'active' ? 'نشط' : 'غادر';
            $salary = number_format($w->monthly_salary, 2);
            $html .= "<tr>
                <td>{$w->name}</td>
                <td>{$w->job_title}</td>
                <td>{$w->joining_date->format('Y-m-d')}</td>
                <td>{$salary}</td>
                <td>{$status}</td>
            </tr>";
        }
        $html .= '</tbody></table></body></html>';

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    private function validateWorker(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'job_title' => 'nullable|string|max:100',
            'monthly_salary' => 'required|numeric|min:0',
            'joining_date' => 'required|date',
            'leaving_date' => 'nullable|date|after_or_equal:joining_date',
            'status' => 'required|in:active,inactive',
            'notes' => 'nullable|string',
        ]);
    }
}