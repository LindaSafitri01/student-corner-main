<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PengaturanPresensi;

class PengaturanPresensiController extends Controller
{
    public function index()
    {
        $setting = PengaturanPresensi::first();
        return view('admin.pengaturan-presensi.index', compact('setting'));
    }

    public function edit(PengaturanPresensi $pengaturanPresensi)
    {
        return view('admin.pengaturan-presensi.edit', ['setting' => $pengaturanPresensi]);
    }

    public function update(Request $request, PengaturanPresensi $pengaturanPresensi)
    {
        $data = $request->validate([
            'lat_kantor' => 'nullable|numeric',
            'long_kantor' => 'nullable|numeric',
            'jam_masuk_mulai' => 'required',
            'jam_masuk_selesai' => 'required',
            'jam_pulang_mulai' => 'required',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = (bool) ($request->input('is_active') ?? false);

        $pengaturanPresensi->update($data);

        return redirect()->route('admin_pengaturan-presensi.index')->with('success', 'Pengaturan presensi diperbarui.');
    }

    public function create()
    {
        return view('admin.pengaturan-presensi.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lat_kantor' => 'nullable|numeric',
            'long_kantor' => 'nullable|numeric',
            'jam_masuk_mulai' => 'required',
            'jam_masuk_selesai' => 'required',
            'jam_pulang_mulai' => 'required',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = (bool) ($request->input('is_active') ?? false);
        PengaturanPresensi::create($data);

        return redirect()->route('admin_pengaturan-presensi.index')->with('success', 'Pengaturan presensi dibuat.');
    }
}
