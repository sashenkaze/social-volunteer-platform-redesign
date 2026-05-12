<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Registration;
use App\Exports\ActivitiesExport;
use Str;
use Yajra\DataTables\Facades\DataTables;


class ActivityController extends Controller
{
    //home function
    public function home()
    {
        $activities = Activity::where('actived', 1)->orderBy('date_start', 'asc')->limit(4)->get();
        return view('home', compact('activities'));
    }

    public function homeAllActivity(Request $request)
    {
        // Ambil data dari input name="search_activity"
        $title = $request->search_activity;
        // Kalau search_activity nggak kosong, cari data
        if ($title != "") {
            // Operator LIKE : mencari data yang mirip/mengandung kata tertentu
            // % digunakan untuk mengaktifkan LIKE
            // $kata : mencari kata belakang
            // Kata% : mencari kata depan
            // %kata% : mencari kata depan, tengah, belakang
            $activities = Activity::where('title', 'LIKE', '%' . $title . '%')->where('actived', 1)->orderBy('created_at', 'DESC')->get();
        } else {
            $activities = Activity::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }

        return view('activities', compact('activities'));
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Activity::whereDate('date_end', '<', now())
            ->where('actived', 1)
            ->update(['actived' => 0]);

        $activities = Activity::all();
        return view('admin.activities.index', compact('activities'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.activities.create');
    }

    public function dataChart()
    {
        try {
            $active = Activity::where('actived', 1)->count();
            $inactive = Activity::where('actived', 0)->count();

            return response()->json([
                'labels' => ['Aktif', 'Nonaktif'],
                'data' => [$active, $inactive]
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'location' => 'required',
            'description' => 'required|min:10',
            'date_start' => 'required|date|after_or_equal:today',
            'date_end' => 'required|date|after_or_equal:date_start',
            'time_start' => 'required|date_format:H:i',
            'time_end' => 'required|date_format:H:i|after:time_start',
            'thumbnail' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'title.required' => 'Judul kegiatan harus diisi',
            'location.required' => 'Lokasi kegiatan harus diisi',
            'description.required' => 'Deskripsi kegiatan harus diisi',
            'description.min' => 'Deskripsi minimal terdiri dari 10 karakter',
            'date_start.required' => 'Tanggal mulai harus diisi',
            'date_end.required' => 'Tanggal selesai harus diisi',
            'date_end.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai',
            'time_start.required' => 'Jam mulai harus diisi',
            'time_end.required' => 'Jam selesai harus diisi',
            'time_end.after' => 'Jam selesai harus setelah jam mulai',
            'thumbnail.image' => 'File harus berupa gambar',
            'thumbnail.mimes' => 'Gambar hanya boleh jpg, jpeg, atau png',
            'thumbnail.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        Activity::create([
            'title' => $request->title,
            'location' => $request->location,
            'description' => $request->description,
            'date_start' => $request->date_start,
            'date_end' => $request->date_end,
            'time_start' => $request->time_start,
            'time_end' => $request->time_end,
            'thumbnail' => $thumbnailPath,
            'user_id' => auth()->id(),
            'actived' => 1,
        ]);

        return redirect()->route('admin.activities.index')->with('success', 'Kegiatan berhasil ditambahkan!');
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $activity = Activity::findOrFail($id);

        $registration = null;


        if (auth()->check()) {
            $registration = Registration::with(['attendance', 'feedback'])
                ->where('user_id', auth()->id())
                ->where('activity_id', $id)
                ->first();
        }


        return view('detail-activity', compact('activity', 'registration'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $activity = Activity::find($id);
        return view('admin.activities.edit', compact('activity'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'location' => 'required',
            'description' => 'required|min:10',
            'date_start' => 'required|date|after_or_equal:date_start',
            'date_end' => 'required|date|after_or_equal:date_start',
            'time_start' => 'required|date_format:H:i',
            'time_end' => 'required|date_format:H:i|after:time_start',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $activity = Activity::findOrFail($id);

        if ($request->hasFile('thumbnail')) {
            if ($activity->thumbnail && file_exists(storage_path('app/public/' . $activity->thumbnail))) {
                unlink(storage_path('app/public/' . $activity->thumbnail));
            }
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        } else {
            $thumbnailPath = $activity->thumbnail;
        }

        $activity->update([
            'title' => $request->title,
            'location' => $request->location,
            'description' => $request->description,
            'date_start' => $request->date_start,
            'date_end' => $request->date_end,
            'time_start' => $request->time_start,
            'time_end' => $request->time_end,
            'thumbnail' => $thumbnailPath,
            'actived' => 1,
        ]);

        return redirect()->route('admin.activities.index')->with('success', 'Data kegiatan berhasil diperbarui!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $activity = Activity::findOrFail($id);
        $activity->delete();

        return redirect()->route('admin.activities.index')->with('success', 'Data kegiatan berhasil dihapus');
    }

    public function patch($id)
    {
        $activity = Activity::findOrFail($id);
        $activity->update([
            'actived' => 0
        ]);

        return redirect()->route('admin.activities.index')->with('success', 'Kegiatan berhasil dinonaktifkan!');
    }

    public function activate($id)
    {
        $activity = Activity::findOrFail($id);
        $activity->update([
            'actived' => 1
        ]);

        return redirect()->route('admin.activities.index')->with('success', 'Kegiatan berhasil diaktifkan!');
    }

    public function exportExcel()
    {
        $file_name = 'data-kegiatan-' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new ActivitiesExport, $file_name);
    }


    public function trash()
    {
        $activities = Activity::onlyTrashed()->get();
        return view('admin.activities.trash', compact('activities'));
    }
    public function restore($id)
    {
        $activity = Activity::onlyTrashed()->find($id);
        $activity->restore();
        return redirect()->route('admin.activities.index')->with('success', 'Data berhasil dikembalikan!');
    }

    public function deletePermanent($id)
    {
        $activity = Activity::onlyTrashed()->find($id);
        $activity->forceDelete();
        return redirect()->route('admin.activities.index')->with('success', 'Data berhasil dihapus permanen!');
    }

    public function history()
    {
        return view('history');
    }

    public function historyDatatables()
{
    $user = auth()->user();

    $query = $user->registrations()
        ->with(['activity', 'attendance', 'feedback'])
        ->orderBy('created_at', 'desc')
        ->get();

    return DataTables::of($query)
        ->addIndexColumn()

        ->addColumn('title', fn($item) => $item->activity->title)
        ->addColumn('location', fn($item) => $item->activity->location)

        ->addColumn(
            'date',
            fn($item) =>
            $item->activity->date_start
            ? $item->activity->date_start->format('d M Y')
            : '-'
        )

        // STATUS BADGE
        ->addColumn('status_badge', function ($item) {
            if (!$item->attendance) {
                return '<span class="badge bg-secondary">Belum Absen</span>';
            }

            return match ($item->attendance->status) {
                'hadir' => '<span class="badge bg-success">Hadir</span>',
                'terlambat' => '<span class="badge bg-warning text-dark">Terlambat</span>',
                default => '<span class="badge bg-danger">Tidak Hadir</span>',
            };
        })

        // FEEDBACK
        ->addColumn('feedback', function ($item) {
            if (!$item->feedback) {
                return '<span class="text-muted">Belum isi</span>';
            }
            return e(\Illuminate\Support\Str::limit($item->feedback->comment, 20));
        })

        // SERTIFIKAT
        ->addColumn('certificate', function ($item) {
            if ($item->attendance && in_array($item->attendance->status, ['hadir', 'terlambat'])) {
                return '<a href="' . route('certificate.generate', $item->activity->id) .
                    '" class="btn btn-sm btn-outline-primary" target="_blank">Unduh</a>';
            }
            return '<span class="text-muted">Tidak tersedia</span>';
        })

        ->rawColumns(['status_badge', 'feedback', 'certificate'])
        ->make(true);
}
}
