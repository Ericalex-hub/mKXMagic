<?php

namespace App\Http\Controllers;

use App\Models\Habilidad;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;

class HabilidadController extends Controller {
    public function index(): View {
        $habilidades = Habilidad::all();
        return view('habilidades.index', ['habilidades' => $habilidades]);
    }

    public function create(): View {
        return view('habilidades.create');
    }

    public function store(Request $request): RedirectResponse {
        $habilidad = new Habilidad();
        $result = false;
        try {
            $txtmessage = 'La habilidad ha sido creada exitosamente.';
            
            $habilidad->nombre = $request->nombre;
            
            $result = $habilidad->save();
            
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
            return redirect()->route('habilidades.index')->with($mensaje);
        } else {
            return back()->withInput()->withErrors($mensaje);
        }
    }

    public function show(Habilidad $habilidad): View {
        $habilidad->load('criaturas');
        return view('habilidades.show', ['habilidad' => $habilidad]);
    }

    public function edit(Habilidad $habilidad): View {
        return view('habilidades.edit', ['habilidad' => $habilidad]);
    }

    public function update(Request $request, Habilidad $habilidad): RedirectResponse {
        $result = false;
        $habilidad->nombre = $request->nombre;
        try {
            $result = $habilidad->save();
            $txtmessage = 'La habilidad ha sido actualizada exitosamente.';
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
            return redirect()->route('habilidades.show', $habilidad)->with($mensaje);
        } else {
            return back()->withInput()->withErrors($mensaje);
        }
    }

    public function destroy(Habilidad $habilidad): RedirectResponse {
        try {
            $habilidad->criaturas()->detach();
            $habilidad->delete();
            $txtmessage = 'La habilidad ha sido eliminada exitosamente.';
        } catch (\Exception $e) {
            $txtmessage = 'Error al eliminar la habilidad.';
        }
        return redirect()->route('habilidades.index')->with(['mensaje' => $txtmessage]);
    }
}