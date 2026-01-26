<?php

namespace App\Http\Controllers;

use App\Models\Ambiente;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class AmbienteController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->get('q', ''));
        $estadoParam = $request->get('estado', 'disponible');
        $estadoValido = in_array($estadoParam, ['disponible', 'no-disponible'], true);

        if (!$estadoValido) {
            $estadoParam = 'disponible';
            $estadoValido = true;
        }

        $mostrarDisponibles = $estadoParam !== 'no-disponible';
        $estadoValor = $mostrarDisponibles ? 0 : 1;

        if ($estadoValido) {
            $query = Ambiente::query()
                ->where('Ambien_Estado', $estadoValor);

            if (!$mostrarDisponibles) {
                $query->join('prestamo', 'ambiente.id', '=', 'prestamo.ambiente_id')
                      ->join('instructor', 'prestamo.instructor_id', '=', 'instructor.id')
                      ->select('ambiente.*', 'instructor.Instruc_Nombres', 'instructor.Instruc_Apellidos');
            }

            $ambientes = $query
                ->when($search, function ($query) use ($search) {
                    $query->where(function($q) use ($search) {
                        $q->where('Ambien_Nombre', 'like', '%' . $search . '%')
                          ->orWhere('Ambien_Capacidad', 'like', '%' . $search . '%')
                          ->orWhere('Ambien_Observaciones', 'like', '%' . $search . '%')
                          ->orWhere('Tipo_A_id', 'like', '%' . $search . '%');
                    });
                })
                ->orderBy('Ambien_Nombre')
                ->paginate(6)
                ->withQueryString();
        } else {
            $ambientes = new LengthAwarePaginator([], 0, 6, 1, [
                'path' => $request->url(),
                'query' => $request->query(),
            ]);
        }

        $counts = [
            'disponibles' => Ambiente::where('Ambien_Estado', 0)->count(),
            'noDisponibles' => Ambiente::where('Ambien_Estado', 1)->count(),
        ];

        if ($request->ajax()) {
            $query = Ambiente::query()
                ->where('Ambien_Estado', $estadoValor);

            if (!$mostrarDisponibles) {
                $query->join('prestamo', 'ambiente.id', '=', 'prestamo.ambiente_id')
                      ->join('instructor', 'prestamo.instructor_id', '=', 'instructor.id')
                      ->select('ambiente.*', 'instructor.Instruc_Nombres', 'instructor.Instruc_Apellidos');
            }

            $ambientesData = $query
                ->when($search, function ($query) use ($search) {
                    $query->where(function($q) use ($search) {
                        $q->where('Ambien_Nombre', 'like', '%' . $search . '%')
                          ->orWhere('Ambien_Capacidad', 'like', '%' . $search . '%')
                          ->orWhere('Ambien_Observaciones', 'like', '%' . $search . '%')
                          ->orWhere('Tipo_A_id', 'like', '%' . $search . '%');
                    });
                })
                ->orderBy('Ambien_Nombre')
                ->get();
            return response()->json([
                'ambientes' => $ambientesData,
            ]);
        }

        return view('ambientes.index', [
            'ambientes' => $ambientes,
            'estadoActivo' => $estadoValido ? $estadoParam : null,
            'mostrarContenido' => $estadoValido,
            'counts' => $counts,
        ]);
    }
}
