<?php

namespace App\Http\Controllers;

use App\Models\RumahSakit;
use Illuminate\Http\Request;

class RumahSakitController extends Controller
{
    public function index(Request $request)
    {
        $rumahSakit = RumahSakit::orderBy('id', 'asc')->paginate(5);

        if ($request->ajax()) {
            return view('rumahsakit.index', compact('rumahSakit'))->render();
        }

        return view('rumahsakit.index', compact('rumahSakit'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_rumah_sakit' => 'required',
            'alamat' => 'required',
            'email' => 'nullable|email',
            'telepon' => 'nullable',
        ]);

        RumahSakit::create($validated);
        return redirect()->back()->with('success', 'Data berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_rumah_sakit' => 'required',
            'alamat' => 'required',
            'email' => 'nullable|email',
            'telepon' => 'nullable',
        ]);

        $data = RumahSakit::findOrFail($id);
        $data->update($validated);

        return response()->json(['success' => true, 'message' => 'Data berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        RumahSakit::destroy($id);
        return response()->json(['success' => true]);
    }
}
