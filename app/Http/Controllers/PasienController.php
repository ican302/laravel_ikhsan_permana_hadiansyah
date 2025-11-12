<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RumahSakit;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $rumahsakit = RumahSakit::all();
        $pasiens = Pasien::with('rumahSakit')->orderBy('id', 'asc')->paginate(10);

        if ($request->ajax()) {
            return view('pasien.index', compact('rumahsakit', 'pasiens'))->render();
        }

        return view('pasien.index', compact('rumahsakit', 'pasiens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required',
            'alamat' => 'required',
            'no_telpon' => 'required',
            'rumah_sakit_id' => 'required'
        ]);

        Pasien::create($request->all());
        return response()->json(['success' => true, 'message' => 'Data berhasil ditambahkan']);
    }

    public function show($id)
    {
        $pasien = Pasien::with('rumahSakit')->findOrFail($id);
        return response()->json($pasien);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pasien' => 'required',
            'alamat' => 'required',
            'no_telpon' => 'required',
            'rumah_sakit_id' => 'required'
        ]);

        $pasien = Pasien::findOrFail($id);
        $pasien->update($request->all());

        return response()->json(['success' => true, 'message' => 'Data berhasil diperbarui']);
    }

    public function destroy($id)
    {
        Pasien::destroy($id);
        return response()->json(['success' => true]);
    }

    public function filter(Request $request)
    {
        $data = Pasien::with('rumahSakit')
            ->when($request->rumah_sakit_id, function ($query) use ($request) {
                $query->where('rumah_sakit_id', $request->rumah_sakit_id);
            })
            ->get();

        return response()->json($data);
    }
}
