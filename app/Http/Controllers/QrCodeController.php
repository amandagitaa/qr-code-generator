<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use Illuminate\Http\Request;

class QrCodeController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function simpan(Request $request)
    {
        QrCode::create([
            'jenis_qr' => $request->jenis_qr,
            'isi_qr' => $request->isi_qr,
            'hasil_qr' => $request->hasil_qr,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'QR berhasil disimpan'
        ]);
    }

    public function riwayat()
    {
        $data = QrCode::latest()->get();
        return view('riwayat', compact('data'));
    }

    public function hapus($id)
    {
        $qr = QrCode::findOrFail($id);
        $qr->delete();

        return redirect('/riwayat');
    }
}