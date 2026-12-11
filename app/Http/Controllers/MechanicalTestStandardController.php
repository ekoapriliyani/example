<?php

namespace App\Http\Controllers;

use App\Models\MechanicalTestStandard;
use Illuminate\Http\Request;

class MechanicalTestStandardController extends Controller
{
    /**
     * Tampilkan form pengaturan Standard Requirement Mechanical Test.
     */
    public function edit()
    {
        $standard = MechanicalTestStandard::current();

        return view('incomingbahanbaku.mechanicaltest.standard', compact('standard'));
    }

    /**
     * Simpan pengaturan Standard Requirement Mechanical Test.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'standard_tensile' => 'nullable|string|max:255',
            'standard_coatingweight' => 'nullable|string|max:255',
            'standard_puntir' => 'nullable|string|max:255',
            'incoming_bahan_baku_id' => 'nullable|integer',
        ]);

        $incomingId = $validated['incoming_bahan_baku_id'] ?? null;
        unset($validated['incoming_bahan_baku_id']);

        MechanicalTestStandard::current()->update($validated);

        if ($incomingId) {
            return redirect()
                ->route('incomingbahanbaku.show', $incomingId)
                ->with('success', 'Standard Requirement Mechanical Test berhasil disimpan.');
        }

        return redirect()
            ->route('incomingbahanbaku.mechanical_test.standard.edit')
            ->with('success', 'Standard Requirement Mechanical Test berhasil disimpan.');
    }
}
