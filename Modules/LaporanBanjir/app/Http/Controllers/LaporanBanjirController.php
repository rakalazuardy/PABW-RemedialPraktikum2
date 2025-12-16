<?php

namespace Modules\LaporanBanjir\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LaporanBanjirController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('laporanbanjir::index');
    }

    public function getData()
    {
        $laporanbanjir = LaporanBanjir::latest()->get();
        return response()->json($laporanbanjir);
    }

    public function store(Request $request){
        $request->validate([
            'user_id' => 'required',
            'lokasi_sensor_id' => 'required',
            'ketinggian_air' => 'required',
            'status_risiko' => 'required',
            'description' => 'required',
            'foto' => 'required|mimes::jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        LaporanBanjir::updateOrCreate(
            ['id' => $request->id],
        [
            'user_id' => $request->user_id,
            'lokasi_sensor_id' => $request->lokasi_sensor_id,
            'ketinggian_air' => $request->ketinggian_air,
            'status_risiko' => $request->status_risiko,
            'description' => $request->description,
            'foto' => $filePath,
        ]

        );
        return response()->json(['success' => 'Data berhasil disimpan.']);
    }

    public function edit($id)
    {
        $laporanbanjir = LaporanBanjir::find($id);
        return response()->json($laporanbanjir);
    }
    public function destroy($id)
    {
        LaporanBanjir::find($id)->delete();
        return response()->json(['success' => 'Data berhasil dihapus.']);
    }
}
