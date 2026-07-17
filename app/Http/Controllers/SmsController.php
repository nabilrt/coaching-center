<?php

namespace App\Http\Controllers;

use App\Models\AcademicClass;
use App\Models\SmsLog;
use App\Models\Student;
use App\Services\SmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SmsController extends Controller
{
    public function logs(Request $request): View
    {
        $logs = SmsLog::with('student', 'sender')
            ->when($request->type, fn ($q, $t) => $q->where('type', $t))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->paginate(25)->withQueryString();

        $stats = [
            'total' => SmsLog::count(),
            'sent' => SmsLog::where('status', 'sent')->count(),
            'failed' => SmsLog::where('status', 'failed')->count(),
        ];

        return view('sms.logs', compact('logs', 'stats'));
    }

    public function compose(SmsService $sms): View
    {
        return view('sms.compose', [
            'classes' => AcademicClass::orderBy('numeric_order')->get(),
            'balance' => $sms->balance(),
            'configured' => $sms->isConfigured(),
        ]);
    }

    public function send(Request $request, SmsService $sms): RedirectResponse
    {
        $data = $request->validate([
            'target' => ['required', 'in:class,all,custom'],
            'academic_class_id' => ['nullable', 'exists:academic_classes,id'],
            'numbers' => ['nullable', 'string'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $recipients = [];

        if ($data['target'] === 'custom') {
            foreach (preg_split('/[\s,;]+/', (string) $data['numbers'], -1, PREG_SPLIT_NO_EMPTY) as $n) {
                $recipients[] = ['to' => $n, 'student_id' => null];
            }
        } else {
            $students = Student::where('status', 'active')
                ->when($data['target'] === 'class', fn ($q) => $q->where('academic_class_id', $data['academic_class_id']))
                ->get();
            foreach ($students as $s) {
                $recipients[] = ['to' => $s->guardian_phone, 'student_id' => $s->id];
            }
        }

        if (empty($recipients)) {
            return back()->with('error', __('No recipients found.'))->withInput();
        }

        $result = $sms->sendBulk($recipients, $data['message'], 'bulk');

        return back()->with('success', __(':sent sent, :failed failed.', $result));
    }
}
