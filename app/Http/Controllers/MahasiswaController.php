<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Peminjaman;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $mahasiswa = Mahasiswa::withCount('peminjaman')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nim', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('jurusan', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->orderBy('nim', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('mahasiswa.index', compact('mahasiswa', 'search'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|string|max:15|unique:mahasiswa,nim',
            'nama' => 'required|string|max:100',
            'jurusan' => 'required|string|max:100',
            'angkatan' => 'required|digits:4|integer',
            'no_hp' => 'nullable|string|max:15',
            'email' => 'required|email|unique:mahasiswa,email',
            'status_aktif' => 'required|boolean',
        ], [
            'nim.unique' => 'NIM mahasiswa sudah terdaftar.',
            'email.unique' => 'Email mahasiswa sudah terdaftar.',
        ]);

        Mahasiswa::create($request->all());

        return redirect()->route('mahasiswa.index')->with('success', 'Anggota mahasiswa berhasil ditambahkan.');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'jurusan' => 'required|string|max:100',
            'angkatan' => 'required|digits:4|integer',
            'no_hp' => 'nullable|string|max:15',
            'email' => ['required', 'email', Rule::unique('mahasiswa', 'email')->ignore($mahasiswa->nim, 'nim')],
            'status_aktif' => 'required|boolean',
        ]);

        $mahasiswa->update($request->all());

        return redirect()->route('mahasiswa.index')->with('success', 'Data anggota mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        if (Peminjaman::where('nim', $mahasiswa->nim)->exists()) {
            return redirect()->route('mahasiswa.index')
                ->with('error', "Mahasiswa {$mahasiswa->nama} ({$mahasiswa->nim}) tidak dapat dihapus karena sudah memiliki riwayat peminjaman.");
        }

        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}