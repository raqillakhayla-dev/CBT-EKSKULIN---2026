<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Http\Request;

class ClassController extends Controller
{
   public function index()
{
    $classes = SchoolClass::with('waliKelas')
        ->withCount('students')
        ->orderBy('nama_kelas')
        ->paginate(10);

    return view('admin.classes.index', compact('classes'));
}

    public function create()
    {
        $waliKelas = User::whereIn(
            'id',
            UserRole::where('role', 'wali_kelas')->pluck('user_id')
        )->orderBy('name')->get();

        return view('admin.classes.create', compact('waliKelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'angkatan' => 'required',
            'wali_kelas_id' => 'nullable|exists:users,id',
        ]);

        if ($request->wali_kelas_id) {
            $isWaliKelas = UserRole::where('user_id', $request->wali_kelas_id)
                ->where('role', 'wali_kelas')
                ->exists();

            if (!$isWaliKelas) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'wali_kelas_id' => 'Akun tersebut bukan Wali Kelas.'
                    ]);
            }
        }

        SchoolClass::create([
            'nama_kelas' => $request->nama_kelas,
            'angkatan' => $request->angkatan,
            'wali_kelas_id' => $request->wali_kelas_id,
        ]);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function edit(SchoolClass $class)
    {
        $waliKelas = User::whereIn(
            'id',
            UserRole::where('role', 'wali_kelas')->pluck('user_id')
        )->orderBy('name')->get();

        return view('admin.classes.edit', compact('class', 'waliKelas'));
    }

    public function update(Request $request, SchoolClass $class)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'angkatan' => 'required',
            'wali_kelas_id' => 'nullable|exists:users,id',
        ]);

        if ($request->wali_kelas_id) {
            $isWaliKelas = UserRole::where('user_id', $request->wali_kelas_id)
                ->where('role', 'wali_kelas')
                ->exists();

            if (!$isWaliKelas) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'wali_kelas_id' => 'Akun tersebut bukan Wali Kelas.'
                    ]);
            }
        }

        $class->update([
            'nama_kelas' => $request->nama_kelas,
            'angkatan' => $request->angkatan,
            'wali_kelas_id' => $request->wali_kelas_id,
        ]);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(SchoolClass $class)
    {
        if ($class->students()->exists()) {
            return redirect()
                ->route('admin.classes.index')
                ->with('error', 'Kelas tidak bisa dihapus karena masih memiliki siswa.');
        }

        $class->delete();

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}
