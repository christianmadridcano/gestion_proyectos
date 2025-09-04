<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;

class ProyectoController extends Controller
{
    /* =========================
       VISTAS (WEB, Blade)
       ========================= */
    // Vista: listar proyectos (BD)
    public function listar()
    {
        $proyectos = Proyecto::orderBy('id')->get();
        return view('proyectos.listar', compact('proyectos'));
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

    /* =========================
       API (JSON responses)
       ========================= */

    // API: listar todos (200) → [] si no hay registros
    public function index()
    {
        return response()->json(Proyecto::orderBy('id')->get(), 200);
    }

    // API: ver 1 proyecto (200 / 404)
    public function show($id)
    {
        $proyecto = Proyecto::find($id);
        return $proyecto
            ? response()->json($proyecto, 200)
            : response()->json(['mensaje' => 'Proyecto no encontrado'], 404);
    }

    // API: crear (201) — TODOS los campos requeridos
    
    public function storeApi(Request $request)
    {
        $data = $request->validate([
            'nombre'       => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'estado'       => 'required|string|max:100',
            'responsable'  => 'required|string|max:150',
            'monto'        => 'required|numeric|min:0',
            'created_by'   => 'required|integer|exists:users,id',
        ]);

        $proyecto = Proyecto::create($data);
        return response()->json($proyecto, 201); // 201 Created
    }

    // API: actualizar por ID (200 / 404) — PATCH/PUT
    public function updateApi(Request $request, $id)
    {
        $proyecto = Proyecto::find($id);
        if (!$proyecto) {
            return response()->json(['mensaje' => 'Proyecto no encontrado'], 404);
        }

        $data = $request->validate([
            'nombre'       => 'sometimes|required|string|max:255',
            'fecha_inicio' => 'sometimes|required|date',
            'estado'       => 'sometimes|required|string|max:100',
            'responsable'  => 'sometimes|required|string|max:150',
            'monto'        => 'sometimes|required|numeric|min:0',
            'created_by'   => 'sometimes|required|integer|exists:users,id',
        ]);

        $proyecto->update($data);
        return response()->json($proyecto->fresh(), 200); // 200 OK
    }

    // API: eliminar por ID (204 / 404) — DELETE
    public function destroyApi($id)
    {
        $proyecto = Proyecto::find($id);
        if (!$proyecto) {
            return response()->json(['mensaje' => 'Proyecto no encontrado'], 404);
        }

        $proyecto->delete();
        return response()->noContent(); // 204 No Content
    }
}
