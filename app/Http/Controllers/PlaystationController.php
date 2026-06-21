<?php

namespace App\Http\Controllers;

use App\Models\Playstation;
use Illuminate\Http\Request;

class PlaystationController extends Controller
{
    public function index()
    {
        $playstations = Playstation::latest()->get();

        return view('playstations.index', compact('playstations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_unit' => 'required',
            'tipe_ps' => 'required',
            'harga_sewa_per_hari' => 'required|numeric',
            'status' => 'Available'
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {

            $gambar = $request->file('gambar')
                ->store('playstations', 'public');
        }

        $kodePS = 'PS' . str_pad(
            (Playstation::count() + 1),
            3,
            '0',
            STR_PAD_LEFT
        );

        Playstation::create([
            'kode_ps' => $kodePS,
            'nama_unit' => $request->nama_unit,
            'tipe_ps' => $request->tipe_ps,
            'harga_sewa_per_hari' => $request->harga_sewa_per_hari,
            'gambar' => $gambar,
            'status' => 'Available'
        ]);

        return redirect()->back()
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function update(Request $request, Playstation $playstation)
    {
        $request->validate([
            'nama_unit' => 'required',
            'tipe_ps' => 'required',
            'harga_sewa_per_hari' => 'required|numeric',
            'status' => 'required|in:Available,Disewa,Maintenance' // Validasi tambahan status
        ]);

        $data = [
            'nama_unit' => $request->nama_unit,
            'tipe_ps' => $request->tipe_ps,
            'harga_sewa_per_hari' => $request->harga_sewa_per_hari,
            'status' => $request->status, // Ambil input status yang diedit
        ];

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request
                ->file('gambar')
                ->store('playstations', 'public');
        }

        $playstation->update($data);

        return redirect()->back()
            ->with('success', 'Data berhasil diupdate');
    }
    public function destroy(Playstation $playstation)
    {
        $playstation->delete();

        return redirect()->back()
            ->with('success', 'Data berhasil dihapus');
    }
}
