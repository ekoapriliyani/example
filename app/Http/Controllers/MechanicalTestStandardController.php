<?php

namespace App\Http\Controllers;

use App\Models\IncomingBahanBaku;
use Illuminate\Http\Request;

class MechanicalTestStandardController extends Controller
{
    /**
     * Tampilkan form pengaturan Standard Requirement Mechanical Test
     * untuk nomor inspeksi tertentu.
     */
    public function edit(IncomingBahanBaku $incomingbahanbaku)
    {
        return view('incomingbahanbaku.mechanicaltest.standard', compact('incomingbahanbaku'));
    }

    /**
     * Simpan pengaturan Standard Requirement Mechanical Test
     * pada nomor inspeksi tertentu.
     */
    public function update(Request $request, IncomingBahanBaku $incomingbahanbaku)
    {
        $validated = $request->validate([
            'standard_tensile' => 'nullable|string|max:255',
            'standard_coatingweight' => 'nullable|string|max:255',
            'standard_puntir' => 'nullable|string|max:255',
        ]);

        $incomingbahanbaku->update($validated);

        return redirect()
            ->route('incomingbahanbaku.show', $incomingbahanbaku->id)
            ->with('success', 'Standard Requirement Mechanical Test berhasil disimpan.');
    }
}
