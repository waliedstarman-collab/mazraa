<?php

namespace App\Http\Controllers;

use App\Models\Payable;
use App\Models\Receivable;
use App\Models\Season;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    public function index()
    {
        $payables = Payable::latest()->get();
        $receivables = Receivable::latest()->get();
        $seasons = Season::latest()->get();

        $totalPayables = $payables->where('status', '!=', 'paid')->sum('remaining_amount');
        $totalReceivables = $receivables->where('status', '!=', 'paid')->sum('remaining_amount');

        return view('accounts.index', compact('payables', 'receivables', 'seasons', 'totalPayables', 'totalReceivables'));
    }

    // إضافة التزام جديد (ما عليك)
    public function storePayable(Request $request)
    {
        $data = $request->validate([
            'creditor_name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'total_amount' => 'required|numeric|min:0.01',
            'due_date' => 'nullable|date',
            'season_id' => 'nullable|exists:seasons,id',
        ]);
        
        $data['paid_amount'] = 0;
        $data['remaining_amount'] = $data['total_amount'];
        $data['status'] = 'unpaid';
        $data['client_id'] = (string) Str::ulid();
        
        Payable::create($data);
        return redirect()->route('accounts.index')->with('success', 'تم إضافة الالتزام بنجاح');
    }

    // إضافة مستحق جديد (ما لك)
    public function storeReceivable(Request $request)
    {
        $data = $request->validate([
            'debtor_name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'total_amount' => 'required|numeric|min:0.01',
            'due_date' => 'nullable|date',
            'season_id' => 'nullable|exists:seasons,id',
        ]);
        
        $data['received_amount'] = 0;
        $data['remaining_amount'] = $data['total_amount'];
        $data['status'] = 'unpaid';
        $data['client_id'] = (string) Str::ulid();
        
        Receivable::create($data);
        return redirect()->route('accounts.index')->with('success', 'تم إضافة المستحق بنجاح');
    }

    // تسجيل دفعة (سداد جزء أو كل المبلغ)
    public function payPayable(Request $request, Payable $payable)
    {
        $request->validate(['amount' => 'required|numeric|min:0.01|max:' . $payable->remaining_amount]);
        
        $payable->paid_amount += $request->amount;
        $payable->remaining_amount -= $request->amount;
        $payable->status = $payable->remaining_amount <= 0 ? 'paid' : 'partial';
        $payable->save();

        return redirect()->route('accounts.index')->with('success', 'تم تسجيل الدفعة بنجاح');
    }

    // استلام دفعة (من عميل)
    public function receiveReceivable(Request $request, Receivable $receivable)
    {
        $request->validate(['amount' => 'required|numeric|min:0.01|max:' . $receivable->remaining_amount]);
        
        $receivable->received_amount += $request->amount;
        $receivable->remaining_amount -= $request->amount;
        $receivable->status = $receivable->remaining_amount <= 0 ? 'paid' : 'partial';
        $receivable->save();

        return redirect()->route('accounts.index')->with('success', 'تم استلام الدفعة بنجاح');
    }

    public function destroyPayable(Payable $payable) {
        $payable->delete();
        return redirect()->route('accounts.index')->with('success', 'تم الحذف');
    }

    public function destroyReceivable(Receivable $receivable) {
        $receivable->delete();
        return redirect()->route('accounts.index')->with('success', 'تم الحذف');
    }

        public function export(Request $request)
    {
        $type = $request->input('type', 'payables');
        $filename = $type . '_' . now()->format('Y-m-d_H-i') . '.xls';

        $html = '<html dir="rtl" lang="ar"><head><meta charset="UTF-8"></head><body>';
        $html .= '<table border="1" cellpadding="5" cellspacing="0" style="text-align:right; font-family: Arial;">';

        if ($type === 'payables') {
            $data = Payable::latest()->get();
            $html .= '<thead><tr style="background-color:#f3f4f6; font-weight:bold;">
                <th>الدائن</th><th>البيان</th><th>الإجمالي</th><th>المدفوع</th><th>المتبقي</th><th>الحالة</th>
            </tr></thead><tbody>';
            foreach ($data as $d) {
                $status = $d->status === 'paid' ? 'مسدد' : ($d->status === 'partial' ? 'جزئي' : 'غير مسدد');
                $html .= "<tr>
                    <td>{$d->creditor_name}</td>
                    <td>{$d->description}</td>
                    <td>" . number_format($d->total_amount, 2) . "</td>
                    <td>" . number_format($d->paid_amount, 2) . "</td>
                    <td>" . number_format($d->remaining_amount, 2) . "</td>
                    <td>{$status}</td>
                </tr>";
            }
        } else {
            $data = Receivable::latest()->get();
            $html .= '<thead><tr style="background-color:#f3f4f6; font-weight:bold;">
                <th>المدين</th><th>البيان</th><th>الإجمالي</th><th>المستلم</th><th>المتبقي</th><th>الحالة</th>
            </tr></thead><tbody>';
            foreach ($data as $d) {
                $status = $d->status === 'paid' ? 'مستلم' : ($d->status === 'partial' ? 'جزئي' : 'غير مستلم');
                $html .= "<tr>
                    <td>{$d->debtor_name}</td>
                    <td>{$d->description}</td>
                    <td>" . number_format($d->total_amount, 2) . "</td>
                    <td>" . number_format($d->received_amount, 2) . "</td>
                    <td>" . number_format($d->remaining_amount, 2) . "</td>
                    <td>{$status}</td>
                </tr>";
            }
        }
        $html .= '</tbody></table></body></html>';

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}