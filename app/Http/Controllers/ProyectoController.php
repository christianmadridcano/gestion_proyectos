<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;

class ProyectoController extends Controller
{
    // Vista: listar proyectos (BD)
    public function listar()
    {
        $proyectos = Proyecto::orderBy('id')->get();
        return view('proyectos.listar', compact('proyectos'));
    }

    // API: listar (JSON)
    public function index()
    {
        return response()->json(Proyecto::orderBy('id')->get());
    }

    // API: ver 1 proyecto (JSON)
    public function show($id)
    {
        $proyecto = Proyecto::find($id);
        return $proyecto
            ? response()->json($proyecto)
            : response()->json(['mensaje' => 'Proyecto no encontrado'], 404);
    }

    // API (simulado): crear (solo para pruebas)
    public function storeApi(Request $request)
    {
        return response()->json([
            'mensaje' => 'Proyecto simulado agregado',
            'datos'   => $request->all(),
        ]);
    }

    // Vista: crear proyecto (POST real a BD)
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'       => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'estado'       => 'required|string|max:100',
            'responsable'  => 'required|string|max:150',
            'monto'        => 'required|numeric|min:0',
            'created_by'   => 'required|integer|exists:users,id',
        ]);

        Proyecto::create($data);

        return redirect()
            ->route('proyectos.index')
            ->with('mensaje', 'Proyecto creado correctamente');
    }

    // Vista: actualizar proyecto (POST->PUT real a BD)
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nombre'       => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'estado'       => 'required|string|max:100',
            'responsable'  => 'required|string|max:150',
            'monto'        => 'required|numeric|min:0',
        ]);

        $proyecto = Proyecto::findOrFail($id);
        $proyecto->update($data);

        return redirect()
            ->route('proyectos.show', $proyecto->id)
            ->with('mensaje', 'Proyecto actualizado correctamente');
    }

    // Vista: eliminar proyecto (real en BD)
    public function destroy($id)
    {
        $proyecto = Proyecto::findOrFail($id);
        $proyecto->delete();

        return redirect()
            ->route('proyectos.index')
            ->with('mensaje', 'Proyecto eliminado correctamente');
    }

    // Vista: formulario de creación
    public function create()
    {
        return view('proyectos.crear');
    }

    // Vista: detalle
    public function showDetalle($id)
    {
        $proyecto = Proyecto::find($id);
        return $proyecto
            ? view('proyectos.detalle', compact('proyecto'))
            : redirect('/proyectos')->with('mensaje', 'Proyecto no encontrado');
    }

    // Vista: formulario de edición
    public function edit($id)
    {
        $proyecto = Proyecto::find($id);
        return $proyecto
            ? view('proyectos.editar', compact('proyecto'))
            : redirect('/proyectos')->with('mensaje', 'Proyecto no encontrado');
    }

    // Vista: confirmación de eliminación
    public function confirmarEliminar($id)
    {
        $proyecto = Proyecto::find($id);
        return $proyecto
            ? view('proyectos.eliminar', compact('proyecto'))
            : redirect('/proyectos')->with('mensaje', 'Proyecto no encontrado');
    }
}
