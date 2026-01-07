<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use App\Models\Sensors;
use Illuminate\Http\Request;

class SensorsController extends Controller
{
    public function index()
    {
        $sensors = Sensor::all();
        return view('sensors.index', compact('sensors'));
    }
    public function create()
    {
        return view('sensors.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'suhu' => 'required|numeric|min:0|max:100',
            'kelembapan' => 'required|numeric|min:10|max:90',
        ], [
            'suhu.required' => 'Suhu harus diisi.',
            'suhu.numeric' => 'Suhu harus berupa angka.',
            'suhu.min' => 'Suhu minimal adalah 0°C.',
            'suhu.max' => 'Suhu maksimal adalah 100°C.',
            'kelembapan.required' => 'Kelembaban harus diisi.',
            'kelembapan.numeric' => 'Kelembaban harus berupa angka.',
            'kelembapan.min' => 'Kelembaban minimal adalah 10%.',
            'kelembapan.max' => 'Kelembaban maksimal adalah 90%.',
        ]);

        Sensor::create([
            'suhu' => $validatedData['suhu'],
            'kelembapan' => $validatedData['kelembapan'],
        ]);

        $successMessage = "Data sensor suhu = {$validatedData['suhu']}°C dan kelembaban = {$validatedData['kelembapan']}% berhasil disimpan!";

        return redirect()->back()->with('success', $successMessage);
    }

    public function show(Request $request) {
        $sensor = Sensor::find($request->id);
        return view('sensors.show', compact('sensor'));
    }

    public function update(Request $request, Sensor $sensor)
    {
        $validatedData = $request->validate([
            'suhu' => 'required|numeric|min:0|max:100',
            'kelembapan' => 'required|numeric|min:10|max:90',
        ], [
            'suhu.required' => 'Suhu harus diisi.',
            'suhu.numeric' => 'Suhu harus berupa angka.',
            'suhu.min' => 'Suhu minimal adalah 0°C.',
            'suhu.max' => 'Suhu maksimal adalah 100°C.',
            'kelembapan.required' => 'Kelembaban harus diisi.',
            'kelembapan.numeric' => 'Kelembaban harus berupa angka.',
            'kelembapan.min' => 'Kelembaban minimal adalah 10%.',
            'kelembapan.max' => 'Kelembaban maksimal adalah 90%.',
        ]);

        $sensor->update([
            'suhu' => $validatedData['suhu'],
            'kelembapan' => $validatedData['kelembapan'],
        ]);

        $successMessage = "Data sensor suhu = {$validatedData['suhu']}°C dan kelembaban = {$validatedData['kelembapan']}% berhasil diupdate!";

        return redirect()->back()->with('success', $successMessage);
    }
    public function delete(Request $request) {
        Sensor::where('', $request->id)->delete();
        $successMessage = 'data berhasil di hapus';
        return redirect()->back()->with('success', $successMessage);
    }
}
