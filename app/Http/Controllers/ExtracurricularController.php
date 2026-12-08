<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserRole;

class ExtracurricularController extends Controller
{
    public function index()
    {
        $extracurriculars = Extracurricular::orderBy('nama_ekskul')
            ->paginate(10);

        return view('admin.extracurriculars.index', compact('extracurriculars'));
    }

    public function create()
    {
        $users = User::whereHas('userRoles', function ($query) {
            $query->where('role', 'guru_eksku');
        })->orderBy('name')->get();

        return view('admin.extracurriculars.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ekskul' => 'required|string|max:255',
            'guru_id' => 'required|exists:users,id',
            'deskripsi' => 'nullable|string',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
        ]);

        $guru = User::findOrFail($validated['guru_id']);

        $isGuruEkskul = UserRole::where('user_id', $guru->id)
            ->where('role', 'guru_eksku')
            ->exists();

        if (!$isGuruEkskul) {
            return back()->withErrors([
                'guru_id' => 'Pengguna yang dipilih bukan Guru Ekskul.',
            ])->withInput();
        }

        Extracurricular::create([
            'nama_ekskul' => $validated['nama_ekskul'],
            'nama_pembina' => $guru->name,
            'guru_id' => $guru->id,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'hari' => $validated['hari'],
        ]);

        return redirect()->route('admin.extracurriculars.index')
            ->with('success', 'Data ekstrakurikuler berhasil ditambahkan.');
    }

    public function edit(Extracurricular $extracurricular)
    {
        $users = User::whereHas('userRoles', function ($query) {
            $query->where('role', 'guru_eksku');
        })->orderBy('name')->get();

        return view('admin.extracurriculars.edit', compact('extracurricular', 'users'));
    }

    public function update(Request $request, Extracurricular $extracurricular)
    {
        $validated = $request->validate([
            'nama_ekskul' => 'required|string|max:255',
            'guru_id' => 'required|exists:users,id',
            'deskripsi' => 'nullable|string',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
        ]);

        $guru = User::findOrFail($validated['guru_id']);

        $isGuruEkskul = UserRole::where('user_id', $guru->id)
            ->where('role', 'guru_eksku')
            ->exists();

        if (!$isGuruEkskul) {
            return back()->withErrors([
                'guru_id' => 'Pengguna yang dipilih bukan Guru Ekskul.',
            ])->withInput();
        }

        $extracurricular->update([
            'nama_ekskul' => $validated['nama_ekskul'],
            'nama_pembina' => $guru->name,
            'guru_id' => $guru->id,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'hari' => $validated['hari'],
        ]);

        return redirect()->route('admin.extracurriculars.index')
            ->with('success', 'Data ekstrakurikuler berhasil diperbarui.');
    }

    public function destroy(Extracurricular $extracurricular)
    {
        $extracurricular->delete();

        return redirect()->route('admin.extracurriculars.index')
            ->with('success', 'Data ekstrakurikuler berhasil dihapus.');
    }
}
