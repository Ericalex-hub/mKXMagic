<?php

namespace App\Http\Controllers;

use App\Models\Mago;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;

class MagoController extends Controller {
    public function index(): View {
        $magos = Mago::all();
        return view('magos.index', ['magos' => $magos]);
    }

    public function create(): View {
        return view('magos.create');
    }

    public function store(Request $request): RedirectResponse {
        $mago = new Mago();
        $result = false;
        try {
            $txtmessage = 'El mago ha sido registrado exitosamente.';
            
            $mago->nombre = $request->nombre;
            $mago->nivel_hechiceria = $request->nivel_hechiceria;
            $mago->especialidad = $request->especialidad;
            $mago->reputacion = $request->reputacion;
            $result = $mago->save();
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
            return redirect()->route('magos.index')->with($mensaje);
        } else {
            return back()->withInput()->withErrors($mensaje);
        }
    }

    public function show(Mago $mago): View {
        $mago->load(['contratos.criatura']);
        return view('magos.show', ['mago' => $mago]);
    }

    public function edit(Mago $mago): View {
        return view('magos.edit', ['mago' => $mago]);
    }

    public function update(Request $request, Mago $mago): RedirectResponse {
        $result = false;
        $mago->nombre = $request->nombre;
        $mago->nivel_hechiceria = $request->nivel_hechiceria;
        $mago->especialidad = $request->especialidad;
        $mago->reputacion = $request->reputacion;
        try {
            $result = $mago->save();
            $txtmessage = 'El mago ha sido actualizado exitosamente.';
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
            return redirect()->route('magos.show', $mago)->with($mensaje);
        } else {
            return back()->withInput()->withErrors($mensaje);
        }
    }

    public function destroy(Mago $mago): RedirectResponse {
        try {
            $mago->delete();
            $txtmessage = 'El mago ha sido eliminado exitosamente.';
        } catch (\Exception $e) {
            $txtmessage = 'Error al eliminar el mago.';
        }
        return redirect()->route('magos.index')->with(['mensaje' => $txtmessage]);
    }
}