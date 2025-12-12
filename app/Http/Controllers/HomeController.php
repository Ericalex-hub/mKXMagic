<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Criatura;
use App\Models\Mago;
use App\Models\Contrato;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller {
    public function __construct() {
        $this->middleware('auth')->only(['index']);
        $this->middleware('verified')->only(['edit']);
    }

    public function index(): View {
        return view('home');
    }

    public function about(): View {
        return view('about');
    }

    public function dashboard(): View {
        $user = Auth::user();
        $totalCriaturas = Criatura::count();
        $totalMagos = Mago::count();
        $totalContratos = Contrato::count();
        $ultimasCriaturas = Criatura::latest()->take(3)->get();
        $ultimosContratos = Contrato::with(['criatura', 'mago'])
            ->latest()
            ->take(5)
            ->get();
        return view('dashboard', [
            'user' => $user,
            'totalCriaturas' => $totalCriaturas,
            'totalMagos' => $totalMagos,
            'totalContratos' => $totalContratos,
            'ultimasCriaturas' => $ultimasCriaturas,
            'ultimosContratos' => $ultimosContratos
        ]);
    }

    public function edit(): View {
        $user = Auth::user();
        return view('auth.edit', ['user' => $user]);
    }

    public function update(Request $request): RedirectResponse {
        $user = Auth::user();
        $result = false;
        try {
            $txtmessage = 'Tu perfil ha sido actualizado exitosamente.';
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            ]);
            $user->name = $request->name;
            $user->email = $request->email;
            $result = $user->save();
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            $txtmessage = 'Error de validación.';
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            $txtmessage = 'Error inesperado al actualizar el perfil.';
        }
        $mensaje = [
            'mensaje' => $txtmessage,
        ];
        if ($result) {
            return redirect()->route('home')->with($mensaje);
        } else {
            return back()->withInput()->withErrors($mensaje);
        }
    }
}