<?php
namespace App\Http\Controllers;

use App\Models\BankTransfer;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BankTransferController extends Controller
{
    public function index(Request $request)
    {
        $query = BankTransfer::with(['owner', 'season'])->latest('transfer_date');

        if ($request->filled('owner_id'))  $query->where('owner_id', $request->owner_id);
        if ($request->filled('season_id')) $query->where('season_id', $request->season_id);

        $transfers = $query->paginate(20)->withQueryString();

        $totalTransfers = BankTransfer::sum('amount');
        $totalExpenses  = Expense::sum('amount');
        $difference     = $totalTransfers - $totalExpenses;

        $perOwner = User::whereIn('role', ['admin', 'viewer'])
            ->get()
            ->map(fn($u) => [
                'owner' => $u,
                'total' => BankTransfer::where('owner_id', $u->id)->sum('amount'),
            ]);

        return view('bank-transfers.index', compact(
            'transfers', 'totalTransfers', 'totalExpenses', 'difference', 'perOwner'
        ));
    }

    public function create(Request $request)
    {
        $owners = User::whereIn('role', ['admin', 'viewer'])->get();
        $selectedOwnerId = $request->user()->isAdmin()
            ? $request->get('owner_id')
            : $request->user()->id;

        return view('bank-transfers.create', compact('owners', 'selectedOwnerId'));
    }

    public function store(Request $request)
    {
        $user    = $request->user();
        $isAdmin = $user->isAdmin();

        $data = $this->validateTransfer($request, $isAdmin);

        if (!$isAdmin) $data['owner_id'] = $user->id;
        $data['created_by'] = $user->id;

        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('transfers', 'public');
        }
        unset($data['attachment']);

        BankTransfer::create($data);

        return redirect()->route('bank-transfers.index')->with('success', 'تمت إضافة التحويل بنجاح');
    }

    public function show(BankTransfer $bankTransfer)
    {
        $bankTransfer->load(['owner', 'season', 'creator']);
        $totalTransfers = BankTransfer::sum('amount');
        $totalExpenses  = Expense::sum('amount');
        $difference     = $totalTransfers - $totalExpenses;

        return view('bank-transfers.show', compact('bankTransfer', 'totalTransfers', 'totalExpenses', 'difference'));
    }

    public function edit(BankTransfer $bankTransfer)
    {
        $this->authorizeEdit($bankTransfer);
        $owners = User::whereIn('role', ['admin', 'viewer'])->get();
        return view('bank-transfers.edit', compact('bankTransfer', 'owners'));
    }

    public function update(Request $request, BankTransfer $bankTransfer)
    {
        $this->authorizeEdit($bankTransfer);
        $user    = $request->user();
        $isAdmin = $user->isAdmin();

        $data = $this->validateTransfer($request, $isAdmin);

        if (!$isAdmin) $data['owner_id'] = $user->id;

        if ($request->hasFile('attachment')) {
            if ($bankTransfer->attachment_path) {
                Storage::disk('public')->delete($bankTransfer->attachment_path);
            }
            $data['attachment_path'] = $request->file('attachment')->store('transfers', 'public');
        }
        unset($data['attachment']);

        $bankTransfer->update($data);

        return redirect()->route('bank-transfers.index')->with('success', 'تم تحديث التحويل');
    }

    public function destroy(BankTransfer $bankTransfer)
    {
        if (!auth()->user()->isAdmin()) abort(403);

        if ($bankTransfer->attachment_path) {
            Storage::disk('public')->delete($bankTransfer->attachment_path);
        }
        $bankTransfer->delete();

        return back()->with('success', 'تم حذف التحويل');
    }

    private function validateTransfer(Request $request, bool $isAdmin): array
    {
        return $request->validate([
            'owner_id'         => [$isAdmin ? 'required' : 'nullable', 'exists:users,id'],
            'transfer_date'    => ['required', 'date'],
            'amount'           => ['required', 'numeric', 'min:0.01'],
            'reference_number' => ['nullable', 'string', 'max:255'],
            'attachment'       => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
            'notes'            => ['nullable', 'string', 'max:1000'],
        ], [
            'attachment.uploaded' => 'فشل رفع الصورة. حجمها أكبر من الحد المسموح في السيرفر — اضغط الصورة أو ارفع upload_max_filesize في php.ini.',
            'attachment.max'      => 'حجم الملف يجب ألا يتجاوز 10 ميجابايت.',
            'attachment.mimes'    => 'صيغة الصورة يجب أن تكون jpg أو png أو webp أو pdf.',
            'attachment.file'     => 'تعذر قراءة الملف المرفق.',
        ]);
    }

    private function authorizeEdit(BankTransfer $bankTransfer): void
    {
        $user = auth()->user();
        if ($user->isAdmin()) return;
        if ($bankTransfer->owner_id !== $user->id) abort(403);
    }

    public function export(Request $request)
    {
        $query = BankTransfer::with(['owner', 'season'])->latest('transfer_date');

        if ($request->filled('owner_id'))  $query->where('owner_id', $request->owner_id);
        if ($request->filled('season_id')) $query->where('season_id', $request->season_id);

        $transfers      = $query->get();
        $totalTransfers = $transfers->sum('amount');
        $totalExpenses  = Expense::sum('amount');
        $difference     = $totalTransfers - $totalExpenses;

        $filename = 'bank-transfers-' . now()->format('Y-m-d') . '.xls';
        $html = '<meta charset="UTF-8"><table dir="rtl" border="1">';
        $html .= '<thead><tr style="background:#f3f4f6;font-weight:bold">'
               . '<th>التاريخ</th><th>المالك</th><th>المبلغ (MRU)</th><th>المرجع</th><th>ملاحظات</th>'
               . '</tr></thead><tbody>';

        foreach ($transfers as $t) {
            $html .= '<tr>'
                   . '<td>' . e($t->transfer_date->format('Y-m-d')) . '</td>'
                   . '<td>' . e($t->owner->name ?? '—') . '</td>'
                   . '<td>' . number_format($t->amount, 2) . '</td>'
                   . '<td>' . e($t->reference_number ?? '—') . '</td>'
                   . '<td>' . e($t->notes ?? '') . '</td>'
                   . '</tr>';
        }

        $html .= '</tbody><tfoot>'
               . '<tr><td colspan="2"><b>إجمالي التحويلات</b></td><td colspan="3"><b>' . number_format($totalTransfers, 2) . ' MRU</b></td></tr>'
               . '<tr><td colspan="2"><b>إجمالي المصروفات</b></td><td colspan="3"><b>' . number_format($totalExpenses, 2) . ' MRU</b></td></tr>'
               . '<tr><td colspan="2"><b>الفرق</b></td><td colspan="3"><b>' . number_format($difference, 2) . ' MRU</b></td></tr>'
               . '</tfoot></table>';

        return response("\xEF\xBB\xBF" . $html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}