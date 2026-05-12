<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Str;

class UserController extends Controller
{
    //untuk user login dan daftar
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'email' => 'required|email:dns|unique:users',
            'password' => 'required|min:8'
        ]);

        $createuser = User::create([
            'name' => $request->first_name . " " . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        if ($createuser) {
            return redirect()->route('login')->with('ok', 'Berhasil membuat akun! Silakan login');
        } else {
            return redirect()->back()->with('error', 'Gagal! Silakan coba lagi');
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $data = $request->only(['email', 'password']);

        if (Auth::attempt($data)) {
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Login berhasil! ');
            } else {
                return redirect()->route('home')->with('success', 'Login berhasil! ');
            }
        } else {
            return redirect()->back()->with('error', 'Login gagal! Silakan coba lagi');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Berhasil logout!');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::where('role', 'user')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.users.index', compact('users'));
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

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $user = User::with([
            'registrations.activity',
            'registrations.attendance',
            'registrations.feedback'
        ])
            ->where('role', 'user')
            ->findOrFail($id);

        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = User::where('role', 'user')->findOrFail($id);

        if ($user->registrations()->count() > 0) {
            return redirect()->back()
                ->with('error', 'User tidak dapat dihapus karena memiliki riwayat kegiatan.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dihapus.');
    }

    public function restore($id)
    {
        $user = User::withTrashed()->where('role', 'user')->findOrFail($id);
        $user->restore();

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dipulihkan.');
    }

    public function trashed()
    {
        $users = User::onlyTrashed()
            ->where('role', 'user')
            ->orderBy('deleted_at', 'desc')
            ->paginate(20);

        return view('admin.users.trash', compact('users'));
    }
}
