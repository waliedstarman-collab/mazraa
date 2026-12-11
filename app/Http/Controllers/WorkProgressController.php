<?php

namespace App\Http\Controllers;

use App\Models\WorkProgress;
use App\Models\WorkProgressAttachment;
use App\Models\Season;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WorkProgressController extends Controller
{
    public function index()
    {
        $progress = WorkProgress::with(['season', 'sector', 'attachments'])->latest('progress_date')->paginate(15);
        return view('work_progress.index', compact('progress'));
    }

    public function create()
    {
        $seasons = Season::latest()->get();
        $sectors = Sector::with('season')->latest()->get();
        return view('work_progress.create', compact('seasons', 'sectors'));
    }

    public function store(Request $request)
    {
        $data = $this->validateProgress($request);
        $data['client_id'] = (string) Str::ulid();
        $progress = WorkProgress::create($data);
        $this->saveAttachments($request, $progress);
        
        return redirect()->route('work-progress.index')->with('success', 'تم تسجيل التطور بنجاح');
    }

    public function edit(WorkProgress $work_progress)
    {
        $seasons = Season::latest()->get();
        $sectors = Sector::with('season')->latest()->get();
        $work_progress->load('attachments');
        return view('work_progress.edit', compact('work_progress', 'seasons', 'sectors'));
    }

    public function update(Request $request, WorkProgress $work_progress)
    {
        $data = $this->validateProgress($request);
        $work_progress->update($data);
        $this->saveAttachments($request, $work_progress);
        
        return redirect()->route('work-progress.index')->with('success', 'تم تحديث التطور');
    }

    public function destroy(WorkProgress $work_progress)
    {
        foreach ($work_progress->attachments as $att) {
            Storage::disk('public')->delete($att->file_path);
        }
        $work_progress->delete();
        return redirect()->route('work-progress.index')->with('success', 'تم الحذف بنجاح');
    }

    public function destroyAttachment(WorkProgressAttachment $attachment)
    {
        Storage::disk('public')->delete($attachment->file_path);
        $attachment->delete();
        return back()->with('success', 'تم حذف المرفق');
    }

        public function export()
    {
        $progress = WorkProgress::with(['sector'])->latest('progress_date')->get();
        $filename = 'work_progress_' . now()->format('Y-m-d_H-i') . '.xls';

        $html = '<html dir="rtl" lang="ar"><head><meta charset="UTF-8"></head><body>';
        $html .= '<table border="1" cellpadding="5" cellspacing="0" style="text-align:right; font-family: Arial;">';
        $html .= '<thead><tr style="background-color:#f3f4f6; font-weight:bold;">
            <th>التاريخ</th>
            <th>المرحلة</th>
            <th>العنوان</th>
            <th>القطاع</th>
            <th>نسبة الإنجاز</th>
            <th>الحالة</th>
        </tr></thead><tbody>';

        foreach ($progress as $p) {
            $statusMap = ['planned' => 'مخطط', 'in_progress' => 'قيد التنفيذ', 'done' => 'مكتمل', 'paused' => 'متوقف'];
            $status = $statusMap[$p->status] ?? $p->status;
            $sector = $p->sector ? $p->sector->crop_name : '—';
            $html .= "<tr>
                <td>{$p->progress_date->format('Y-m-d')}</td>
                <td>{$p->phase}</td>
                <td>{$p->title}</td>
                <td>{$sector}</td>
                <td>{$p->progress_percent}%</td>
                <td>{$status}</td>
            </tr>";
        }
        $html .= '</tbody></table></body></html>';

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    private function validateProgress(Request $request): array
    {
        return $request->validate([
            'progress_date' => 'required|date',
            'phase' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'progress_percent' => 'required|integer|min:0|max:100',
            'status' => 'required|in:planned,in_progress,done,paused',
            'season_id' => 'nullable|exists:seasons,id',
            'sector_id' => 'nullable|exists:sectors,id',
            'description' => 'nullable|string',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:5120|mimes:jpg,jpeg,png,pdf,webp',
        ]);
    }

    private function saveAttachments(Request $request, WorkProgress $progress): void
    {
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('work_progress', 'public');
                WorkProgressAttachment::create([
                    'work_progress_id' => $progress->id,
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'size_bytes' => $file->getSize(),
                ]);
            }
        }
    }
}