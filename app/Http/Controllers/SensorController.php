<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function index()
    {
        $sensors = Sensor::latest()->paginate(10);
        return view('sensors.index', compact('sensors'));
    }

    public function create()
    {
        return view('sensors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'suhu' => 'required|numeric|min:0|max:100',
            'kelembapan' => 'required|numeric|min:0|max:100',
        ], [
            'suhu.required' => 'Suhu wajib diisi.',
            'suhu.numeric' => 'Suhu harus berupa angka.',
            'suhu.min' => 'Suhu minimal 0°C.',
            'suhu.max' => 'Suhu maksimal 100°C.',
            'kelembapan.required' => 'Kelembaban wajib diisi.',
            'kelembapan.numeric' => 'Kelembaban harus berupa angka.',
            'kelembapan.min' => 'Kelembaban minimal 0%.',
            'kelembapan.max' => 'Kelembaban maksimal 100%.',
        ]);

        Sensor::create($validated);

        return redirect()->route('sensors.index')
            ->with('success', 'Data sensor berhasil ditambahkan!');
    }

    public function edit(Sensor $sensor)
    {
        return view('sensors.edit', compact('sensor'));
    }

    public function update(Request $request, Sensor $sensor)
    {
        $validated = $request->validate([
            'suhu' => 'required|numeric|min:0|max:100',
            'kelembapan' => 'required|numeric|min:0|max:100',
        ], [
            'suhu.required' => 'Suhu wajib diisi.',
            'suhu.numeric' => 'Suhu harus berupa angka.',
            'suhu.min' => 'Suhu minimal 0°C.',
            'suhu.max' => 'Suhu maksimal 100°C.',
            'kelembapan.required' => 'Kelembaban wajib diisi.',
            'kelembapan.numeric' => 'Kelembaban harus berupa angka.',
            'kelembapan.min' => 'Kelembaban minimal 0%.',
            'kelembapan.max' => 'Kelembaban maksimal 100%.',
        ]);

        $sensor->update($validated);

        return redirect()->route('sensors.index')
            ->with('success', "Data sensor berhasil diupdate! Suhu: {$sensor->suhu}°C, Kelembaban: {$sensor->kelembapan}%");
    }

    public function destroy(Sensor $sensor)
    {
        $id = $sensor->id;
        $sensor->delete();

        return redirect()->route('sensors.index')
            ->with('success', "Data sensor #{$id} berhasil dihapus!");
    }

    /**
     * Delete all sensor records and return a message with deleted IDs/count.
     */
    public function destroyAll(Request $request)
    {
        $ids = Sensor::query()->pluck('id')->toArray();

        if (empty($ids)) {
            return redirect()->route('sensors.index')
                ->with('success', 'Tidak ada data sensor untuk dihapus.');
        }

        // Delete all records
        Sensor::query()->delete();

        $count = count($ids);
        $idsList = implode(', ', $ids);

        return redirect()->route('sensors.index')
            ->with('success', "Berhasil menghapus {$count} data sensor (IDs: {$idsList}).");
    }

    public function show(Sensor $sensor)
    {
        return view('sensors.show', compact('sensor'));
    }
}
