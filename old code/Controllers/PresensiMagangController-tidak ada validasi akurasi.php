<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PresensiMagang;
use App\Models\PendaftaranMagang;
use App\Models\PengaturanPresensi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PresensiMagangController extends Controller
{
    /**
     * Halaman presensi
     */
    public function index()
    {
        $user = Auth::user();

        $pendaftaran = PendaftaranMagang::where('user_id', $user->id)
            ->where('status', 'diterima')
            ->first();

        $presensiHariIni = null;

        if ($pendaftaran) {
            $presensiHariIni = PresensiMagang::where('id_pendaftaran_magang', $pendaftaran->id)
                ->where('tanggal', Carbon::today())
                ->first();
        }

        return view('presensi.index', compact('presensiHariIni'));
    }

    /**
     * Show form page for presensi masuk
     */
    public function formMasuk($pendaftaran = null)
    {
        $user = Auth::user();

        // Ambil data pendaftaran magang yang valid
        if ($pendaftaran) {
            $p = PendaftaranMagang::find($pendaftaran);
            if (! $p || $p->user_id !== $user->id || $p->status !== 'diterima') {
                $pendaftaran = null;
            } else {
                $pendaftaran = $p;
            }
        } else {
            $pendaftaran = PendaftaranMagang::where('user_id', $user->id)
                ->where('status', 'diterima')
                ->first();
        }

        // Pengaturan presensi (jam kerja, radius, dll)
        $setting = PengaturanPresensi::where('is_active', 1)->first();

        //waktu & tanggal server
        $serverDate = Carbon::now()->format('d-m-Y');
        $serverTime = Carbon::now()->format('H:i:s');

        return view('presensi.masuk', compact(
            'pendaftaran',
            'setting',
            'serverDate',
            'serverTime'
        ));
    }

    /**
     * Show form page for presensi pulang
     */
    public function formPulang($pendaftaran = null)
    {
        $user = Auth::user();

        if ($pendaftaran) {
            $p = PendaftaranMagang::find($pendaftaran);
            if (! $p || $p->user_id !== $user->id || $p->status !== 'diterima') {
                $pendaftaran = null;
            } else {
                $pendaftaran = $p;
            }
        } else {
            $pendaftaran = PendaftaranMagang::where('user_id', $user->id)
                ->where('status', 'diterima')
                ->first();
        }

        $presensiHariIni = null;

        if ($pendaftaran) {
            $presensiHariIni = PresensiMagang::where('id_pendaftaran_magang', $pendaftaran->id)
                ->where('tanggal', Carbon::today())
                ->first();
        }

        $setting = PengaturanPresensi::where('is_active', 1)->first();

        //waktu & tanggal server
        $serverDate = Carbon::now()->format('d-m-Y');
        $serverTime = Carbon::now()->format('H:i:s');

        return view('presensi.pulang', compact(
            'pendaftaran',
            'presensiHariIni',
            'setting',
            'serverDate',
            'serverTime'
        ));

        //return view('presensi.pulang', compact('pendaftaran', 'presensiHariIni', 'setting'));
    }

    /**
     * User: lihat riwayat presensi (own pendaftaran)
     */
    public function history()
    {
        $user = Auth::user();
        $pendaftaran = PendaftaranMagang::where('user_id', $user->id)->where('status', 'diterima')->first();
        if (! $pendaftaran) {
            return back()->with('error', 'Anda belum memiliki pendaftaran magang yang diterima.');
        }

        $presensis = PresensiMagang::where('id_pendaftaran_magang', $pendaftaran->id)->orderBy('tanggal', 'desc')->get();
        return view('presensi.history', compact('pendaftaran', 'presensis'));
    }

    /**
     * Admin: lihat daftar hadir peserta untuk pendaftaran tertentu
     */
    public function adminIndex($pendaftaran_id)
    {
        $pendaftaran = PendaftaranMagang::findOrFail($pendaftaran_id);
        $presensis = PresensiMagang::where('id_pendaftaran_magang', $pendaftaran->id)->orderBy('tanggal', 'desc')->get();
        return view('admin.pendaftaran-magang.presensi-magang', compact('pendaftaran', 'presensis'));
    }

    /**
     * Presensi Masuk
     */
    /*public function presensiMasuk(Request $request)
    {
        $request->validate([
            'lat_masuk'  => 'required_if:status,hadir|numeric',
            'long_masuk' => 'required_if:status,hadir|numeric',
        ]);

        $user = Auth::user();

        $pendaftaran = PendaftaranMagang::where('user_id', $user->id)
            ->where('status', 'diterima')
            ->firstOrFail();

        $cek = PresensiMagang::where('id_pendaftaran_magang', $pendaftaran->id)
            ->whereDate('tanggal', Carbon::today())
            ->first();

        if ($cek) {
            return back()->with('error', 'Anda sudah presensi hari ini.');
        }

        PresensiMagang::create([
            'id_pendaftaran_magang' => $pendaftaran->id,
            'tanggal'               => Carbon::today(),
            'jam_masuk'             => Carbon::now()->format('H:i:s'),
            'lat_masuk'             => $request->lat_masuk,
            'long_masuk'            => $request->long_masuk,
            'status'                => 'Hadir',
        ]);

        return back()->with('success', 'Presensi masuk berhasil.');
    }*/
    public function presensiMasuk(Request $request)
    {
        $request->validate([
            'lat_masuk'  => 'required_if:status,hadir|numeric',
            'long_masuk' => 'required_if:status,hadir|numeric',
            'accuracy'   => 'required|numeric|max:50'
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();

            $pendaftaran = PendaftaranMagang::where('user_id', $user->id)
                ->where('status', 'diterima')
                ->firstOrFail();

            $cek = PresensiMagang::where('id_pendaftaran_magang', $pendaftaran->id)
                ->whereDate('tanggal', Carbon::today())
                ->first();

            if ($cek) {
                return redirect()
                    ->route('daftar-magang.presensi')
                    ->with('error', 'Anda sudah melakukan presensi hari ini.');
            }

            PresensiMagang::create([
                'id_pendaftaran_magang' => $pendaftaran->id,
                'tanggal'               => Carbon::today(),
                'jam_masuk'             => Carbon::now()->format('H:i:s'),
                'lat_masuk'             => $request->lat_masuk,
                'long_masuk'            => $request->long_masuk,
                'status'                => 'hadir',
            ]);

            DB::commit();

            return redirect()
                ->route('daftar-magang.presensi')
                ->with('success', 'Presensi masuk berhasil disimpan.');

        } catch (\Throwable $e) {

            DB::rollBack();
            Log::error('Presensi masuk gagal', ['error' => $e->getMessage()]);

            return redirect()
                ->route('daftar-magang.presensi')
                ->with('error', 'Presensi masuk gagal disimpan. Silakan coba lagi.');
        }
    }


    /**
     * Presensi Pulang
     */
    public function presensiPulang(Request $request)
    {
        $request->validate([
            'lat_pulang'  => 'required|numeric',
            'long_pulang' => 'required|numeric',
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();

            $pendaftaran = PendaftaranMagang::where('user_id', $user->id)
                ->where('status', 'diterima')
                ->firstOrFail();

            $presensi = PresensiMagang::where('id_pendaftaran_magang', $pendaftaran->id)
                ->whereDate('tanggal', Carbon::today())
                ->first();

            if (! $presensi) {
                return redirect()
                    ->route('daftar-magang.presensi')
                    ->with('error', 'Anda belum melakukan presensi masuk hari ini.');
            }

            if ($presensi->jam_pulang) {
                return redirect()
                    ->route('daftar-magang.presensi')
                    ->with('error', 'Anda sudah melakukan presensi pulang hari ini.');
            }

            // Update presensi pulang
            $presensi->update([
                'jam_pulang'  => Carbon::now()->format('H:i:s'),
                'lat_pulang'  => $request->lat_pulang,
                'long_pulang' => $request->long_pulang,
            ]);

            DB::commit();

            return redirect()
                ->route('daftar-magang.presensi')
                ->with('success', 'Presensi pulang berhasil disimpan.');

        } catch (\Throwable $e) {

            DB::rollBack();
            Log::error('Presensi pulang gagal', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return redirect()
                ->route('daftar-magang.presensi')
                ->with('error', 'Presensi pulang gagal disimpan. Silakan coba lagi.');
        }
    }



    /**
     * Hitung jarak user ke kantor
     */
    /*private function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // meter

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }*/
}
