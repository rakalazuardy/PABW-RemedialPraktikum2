<?php

namespace Modules\LokasiSensor\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\LokasiSensor\Models\LokasiSensor    ;

class LokasiSensorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('lokasisensor::index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function getData()
    {
        $lokasisensor = LokasiSensor::latest()->get();
        return response()->json($lokasisensor);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
        $request->validate([
            'nama_lokasi' => 'required',
            'kecamatan' => 'required',
            'deskripsi' => 'nullable',
        ]);
        LokasiSensor::updateOrCreate(
            ['id' => $request->id],
            $request->all()
        );
        return response()->json(['success' => 'Data berhasil disimpan.']);
    }

    public function edit($id)
    {
        $lokasisensor = LokasiSensor::find($id);
        return response()->json($lokasisensor);
    }
    public function destroy($id)
    {
        LokasiSensor::find($id)->delete();
        return response()->json(['success' => 'Data berhasil dihapus.']);
    }


}
