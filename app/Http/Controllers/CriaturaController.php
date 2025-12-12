<?php

namespace App\Http\Controllers;

use App\Models\Criatura;
use App\Models\Habilidad;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;

class CriaturaController extends Controller {
    public function index(): View {
        $criaturas = Criatura::with('habilidades')->get();
        return view('criaturas.index', ['criaturas' => $criaturas]);
    }

    public function create(): View {
        $habilidades = Habilidad::all();
        return view('criaturas.create', ['habilidades' => $habilidades]);
    }

    public function store(Request $request): RedirectResponse {
        $criatura = new Criatura();
        $result = false;
        try {
            $txtmessage = 'La criatura ha sido creada exitosamente.';
            $criatura->nombre = $request->nombre;
            $criatura->especie_magica = $request->especie_magica;
            $criatura->temperamento = $request->temperamento;
            $criatura->poderes_especiales = $request->poderes_especiales;
            $criatura->dieta = $request->dieta;
            $criatura->precio_hora = $request->precio_hora;
            $result = $criatura->save();
            if ($request->has('habilidades')) {
                $criatura->habilidades()->attach($request->habilidades);
            }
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
            return redirect()->route('criaturas.index')->with($mensaje);
        } else {
            return back()->withInput()->withErrors($mensaje);
        }
    }

    public function show(Criatura $criatura): View {
        $criatura->load(['habilidades', 'contratos.mago']);
        return view('criaturas.show', ['criatura' => $criatura]);
    }

    public function edit(Criatura $criatura): View {
        $habilidades = Habilidad::all();
        $habilidadesCriatura = $criatura->habilidades->pluck('id')->toArray();
        return view('criaturas.edit', [
            'criatura' => $criatura,
            'habilidades' => $habilidades,
            'habilidadesCriatura' => $habilidadesCriatura
        ]);
    }

    public function update(Request $request, Criatura $criatura): RedirectResponse {
        $result = false;
        $criatura->nombre = $request->nombre;
        $criatura->especie_magica = $request->especie_magica;
        $criatura->temperamento = $request->temperamento;
        $criatura->poderes_especiales = $request->poderes_especiales;
        $criatura->dieta = $request->dieta;
        $criatura->precio_hora = $request->precio_hora;
        try {
            $result = $criatura->save();
            if ($request->has('habilidades')) {
                $criatura->habilidades()->sync($request->habilidades);
            } else {
                $criatura->habilidades()->detach();
            }            
            $txtmessage = 'La criatura ha sido actualizada exitosamente.';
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
            return redirect()->route('criaturas.show', $criatura)->with($mensaje);
        } else {
            return back()->withInput()->withErrors($mensaje);
        }
    }

    public function destroy(Criatura $criatura): RedirectResponse {
        try {
            $criatura->habilidades()->detach();
            $criatura->delete();
            $txtmessage = 'La criatura ha sido eliminada exitosamente.';
        } catch (\Exception $e) {
            $txtmessage = 'Error al eliminar la criatura.';
        }
        return redirect()->route('criaturas.index')->with(['mensaje' => $txtmessage]);
    }
}