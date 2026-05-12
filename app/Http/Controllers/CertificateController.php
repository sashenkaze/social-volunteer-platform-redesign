<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class CertificateController extends Controller
{
    /**
     * Halaman admin untuk melihat semua sertifikat
     */

    public function generate($activityId)
    {
        $user = Auth::user();
        $activity = Activity::findOrFail($activityId);

        $registration = Registration::where('user_id', $user->id)
            ->where('activity_id', $activityId)
            ->where('status', 'approved')
            ->with(['attendance', 'feedback'])
            ->first();

        if (!$registration || !$registration->attendance) {
            abort(403, 'Anda tidak memiliki akses ke sertifikat ini.');
        }

        if ($registration->attendance->status === 'tidak_hadir') {
            abort(403, 'Anda tidak hadir dalam kegiatan ini sehingga tidak berhak mendapatkan sertifikat.');
        }

        if (!$registration->feedback) {
            abort(403, 'Harap berikan feedback terlebih dahulu sebelum mengunduh sertifikat.');
        }

        $attendanceDate = Carbon::parse($registration->attendance->created_at)->format('d F Y');
        $currentDate = Carbon::now()->format('d F Y');

        $data = [
            'user_name' => $user->name,
            'activity_title' => $activity->title,
            'activity_location' => $activity->location,
            'attendance_date' => $attendanceDate,
            'certificate_date' => $currentDate,
            'certificate_number' => 'CERT-' . strtoupper(substr(md5($user->id . $activity->id), 0, 8)),
        ];

        $pdf = Pdf::loadView('certificates.template', $data);

        return $pdf->download('Sertifikat_' . str_replace(' ', '_', $activity->title) . '.pdf');
    }

    public function adminGenerate($registrationId)
    {
        $registration = Registration::with(['user', 'activity', 'attendance'])
            ->where('status', 'approved')
            ->whereHas('attendance')
            ->findOrFail($registrationId);

        $user = $registration->user;
        $activity = $registration->activity;

        if (!$user || !$activity) {
            abort(404, 'Data tidak lengkap');
        }

        if ($registration->attendance->status === 'tidak_hadir') {
            abort(403, 'User tidak hadir dalam kegiatan ini sehingga tidak berhak mendapatkan sertifikat.');
        }

        $attendanceDate = Carbon::parse($registration->attendance->created_at)
            ->locale('id')
            ->isoFormat('dddd, D MMMM YYYY');
        $currentDate = Carbon::now()->locale('id')->isoFormat('D MMMM YYYY');

        $certNumber = 'INDRV-' . date('Ymd') . '-' . $registrationId;

        $data = [
            'user_name' => strtoupper($user->name),
            'activity_title' => $activity->title,
            'activity_location' => $activity->location,
            'attendance_date' => $attendanceDate,
            'certificate_date' => $currentDate,
            'certificate_number' => $certNumber,
        ];

        $pdf = Pdf::loadView('certificates.template', $data)
            ->setPaper('a4', 'landscape');

        $filename = 'Sertifikat_' . str_replace(' ', '_', $user->name) . '.pdf';

        return $pdf->download($filename);
    }

    public function adminIndex()
    {
        $registrations = Registration::where('status', 'approved')
            ->whereHas('attendance', function ($query) {
                $query->whereIn('status', ['hadir', 'terlambat']);
            })
            ->whereHas('feedback')
            ->with(['user', 'activity', 'attendance', 'feedback'])
            ->latest()
            ->paginate(12);

        return view('admin.certificates.index', compact('registrations'));
    }

    /**
     * Generate sertifikat untuk admin
     */

}
