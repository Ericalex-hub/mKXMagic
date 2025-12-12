<?php

namespace App\Http\Controllers;
use App\Models\Contrato;
use App\Models\Criatura;
use App\Models\Mago;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;

class ContratoController extends Controller {
    public function index(): View {
        $contratos = Contrato::with(['criatura', 'mago'])->get();
        return view('contratos.index', ['contratos' => $contratos]);
    }

    public function create(): View {
        $criaturas = Criatura::all();
        $magos = Mago::all();
        return view('contratos.create', ['criaturas' => $criaturas, 'magos' => $magos]);
    }

    public function store(Request $request): RedirectResponse {
        $contrato = new Contrato();
        $result = false;
        try {
            $txtmessage = 'El contrato ha sido creado exitosamente.';          
            $contrato->criatura_id = $request->criatura_id;
            $contrato->mago_id = $request->mago_id;
            $contrato->tarea = $request->tarea;
            $contrato->duracion_horas = $request->duracion_horas;
            $contrato->fecha_contrato = $request->fecha_contrato;
            $contrato->calificacion = $request->calificacion;
            $result = $contrato->save();           
        } catch (UniqueConstraintViolationException $e) {
            $txtmessage = 'Error: clave única duplicada.';
        } catch (QueryException $e) {
            $txtmessage = 'Error en la consulta de base de datos.';
        } catch (\Exception $e) {
            $txtmessage = 'Error inesperado.';
        }
        $mensaje = [
            'mensaje' => $txtmessage,
        ];
        if ($result) {
            return redirect()->route('contratos.index')->with($mensaje);
        } else {
            return back()->withInput()->withErrors($mensaje);
        }
    }

    public function show(Contrato $contrato): View {
        $contrato->load(['criatura', 'mago']);
        return view('contratos.show', ['contrato' => $contrato]);
    }

    public function edit(Contrato $contrato): View {
        $criaturas = Criatura::all();
        $magos = Mago::all();
        return view('contratos.edit', [
            'contrato' => $contrato,
            'criaturas' => $criaturas,
            'magos' => $magos
        ]);
    }

    public function update(Request $request, Contrato $contrato): RedirectResponse {
        $result = false;
        
        $contrato->criatura_id = $request->criatura_id;
        $contrato->mago_id = $request->mago_id;
        $contrato->tarea = $request->tarea;
        $contrato->duracion_horas = $request->duracion_horas;
        $contrato->fecha_contrato = $request->fecha_contrato;
        $contrato->calificacion = $request->calificacion;
        
        try {
            $result = $contrato->save();
            $txtmessage = 'El contrato ha sido actualizado exitosamente.';
        } catch (UniqueConstraintViolationException $e) {
            $txtmessage = 'Error: clave única duplicada.';
        } catch (QueryException $e) {
            $txtmessage = 'Error en la consulta de base de datos.';
        } catch (\Exception $e) {
            $txtmessage = 'Error inesperado.';
        }
        
        $mensaje = [
            'mensaje' => $txtmessage,
        ];
        
        if ($result) {
            return redirect()->route('contratos.show', $contrato)->with($mensaje);
        } else {
            return back()->withInput()->withErrors($mensaje);
        }
    }

    public function destroy(Contrato $contrato): RedirectResponse {
        try {
            $contrato->delete();
            $txtmessage = 'El contrato ha sido eliminado exitosamente.';
        } catch (\Exception $e) {
            $txtmessage = 'Error al eliminar el contrato.';
        }
        
        return redirect()->route('contratos.index')->with(['mensaje' => $txtmessage]);
    }
}