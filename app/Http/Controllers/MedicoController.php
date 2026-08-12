<?php

namespace App\Http\Controllers;

use App\Models\Medico;

class MedicoController extends Controller
{
    public function show($id_medico)
    {
        $medico = Medico::with(['region', 'servicios.region'])->findOrFail($id_medico);

        return view('medicos.show', compact('medico'));
    }

    public function toggleEstado($id_medico)
    {
        $medico = Medico::findOrFail($id_medico);
        $medico->estado = $medico->estado ? 0 : 1;
        $medico->save();

        return back()->with('success', 'Estado del médico actualizado.');
    }
}
