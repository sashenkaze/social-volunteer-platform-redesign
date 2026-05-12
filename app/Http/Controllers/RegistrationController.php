<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $registrations = Registration::with(['user', 'activity'])->latest()->get();
        return view('admin.registrations.index', compact('registrations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $activityId)
    {
        $request->validate([
            'reason' => 'required|min:5',
            'phone' => 'required',
        ]);

        $user = auth()->user();

        $existingRegistration = Registration::where('user_id', $user->id)
            ->where('activity_id', $activityId)
            ->first();

        if ($existingRegistration && $existingRegistration->status === 'rejected') {
            $existingRegistration->update([
                'status' => 'pending',
                'reason' => $request->reason,
                'phone' => $request->phone,
                'admin_notes' => null,
                'updated_at' => now(),
            ]);

            return back()->with('success', 'Pendaftaran berhasil diajukan ulang!');
        }

        if ($existingRegistration) {
            if ($existingRegistration->status === 'pending') {
                return back()->with('error', 'Anda sudah mendaftar kegiatan ini. Tunggu persetujuan admin.');
            }
            if ($existingRegistration->status === 'approved') {
                return back()->with('error', 'Anda sudah terdaftar dan disetujui untuk kegiatan ini.');
            }
        }

        try {
            Registration::create([
                'user_id' => $user->id,
                'activity_id' => $activityId,
                'reason' => $request->reason,
                'phone' => $request->phone,
                'status' => 'pending',
            ]);

        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->errorInfo[1] == 1062) {
                return back()->with('error', 'Kamu sudah mendaftar kegiatan ini, sabar menunggu keputusan admin ya!');
            }
            throw $e;
        }

        return back()->with('success', 'Pendaftaran terkirim, tunggu persetujuan admin.');
    }

    public function approve($id)
    {
        $reg = Registration::findOrFail($id);
        $reg->update(['status' => 'approved']);
        return back()->with('success', 'Pendaftaran disetujui.');
    }

    public function reject($id)
    {
        $reg = Registration::findOrFail($id);
        $reg->update(['status' => 'rejected']);
        return back()->with('success', 'Pendaftaran ditolak.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Registration $registration)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Registration $registration)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Registration $registration)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Registration $registration)
    {
        //
    }
}
