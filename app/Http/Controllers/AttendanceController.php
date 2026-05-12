<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $attendance = Attendance::with(['registration.user', 'registration.activity'])
            ->latest()
            ->get();

        return view('admin.attendance.index', compact('attendance'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function chartData()
{
    $records = Attendance::with('registration')
        ->whereHas('registration.feedback')
        ->get()
        ->groupBy(function ($att) {
            return Carbon::parse($att->created_at)->format('Y-m-d');
        })
        ->toArray();

    $labels = array_keys($records);
    $data = [];

    foreach ($records as $date => $attData) {
        $data[] = count($attData);
    }

    return response()->json([
        'labels' => $labels,
        'data' => $data,
    ]);
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'registration_id' => 'required|exists:registrations,id',
            'status' => 'required|in:hadir,terlambat,tidak_hadir',
        ]);

        Attendance::updateOrCreate(
            ['registration_id' => $request->registration_id],
            ['status' => $request->status]
        );

        return back()
            ->with('success', 'Kehadiran berhasil disimpan.')
            ->with('attendance_done', true);
    }



    /**
     * Display the specified resource.
     */
    public function show(Attendance $attendance)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Attendance $attendance)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Attendance $attendance)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Attendance $attendance)
    {
        //
    }
}
