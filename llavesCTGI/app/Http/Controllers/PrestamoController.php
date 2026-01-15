<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use App\Models\Instructor;
use App\Models\Ambiente;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    public function index(Request $request)
    {
        $search = trim(preg_replace('/\s+/', ' ', $request->get('q', '')));

        // Prestamos activos paginados
        $prestamos = Prestamo::where('estado', 1)
            ->with(['instructor', 'ambiente'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('ambiente', function ($qa) use ($search) {
                        $qa->where('Ambien_Nombre', 'LIKE', "%{$search}%");
                    })->orWhereHas('instructor', function ($qi) use ($search) {
                        $qi->where('Instruc_Nombres', 'LIKE', "%{$search}%")
                           ->orWhere('Instruc_Apellidos', 'LIKE', "%{$search}%")
                           ->orWhereRaw("CONCAT_WS(' ', Instruc_Nombres, Instruc_Apellidos) LIKE ?", ["%{$search}%"])
                           ->orWhereRaw("CONCAT_WS(' ', Instruc_Apellidos, Instruc_Nombres) LIKE ?", ["%{$search}%"]);
                    });
                });
            })
            ->orderBy('fecha_prestamo', 'desc')
            ->paginate(5)
            ->withQueryString();

        // Instructores disponibles
        $instructores = Instructor::where('Instruc_Estado', 0)
            ->orderBy('Instruc_Nombres')
            ->get();

        // Ambientes disponibles
        $ambientes = Ambiente::where('Ambien_Estado', 0)
            ->orderBy('Ambien_Nombre')
            ->get();

        return view('prestamos.index', compact(
            'prestamos',
            'instructores',
            'ambientes',
            'search'
        ));
    }

    public function search(Request $request)
    {
        $search = trim(preg_replace('/\s+/', ' ', $request->get('q', '')));

        $prestamos = Prestamo::where('estado', 1)
            ->with([
                'instructor:id,Instruc_Nombres,Instruc_Apellidos',
                'ambiente:id,Ambien_Nombre',
            ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('ambiente', function ($qa) use ($search) {
                        $qa->where('Ambien_Nombre', 'LIKE', "%{$search}%");
                    })->orWhereHas('instructor', function ($qi) use ($search) {
                        $qi->where('Instruc_Nombres', 'LIKE', "%{$search}%")
                           ->orWhere('Instruc_Apellidos', 'LIKE', "%{$search}%")
                           ->orWhereRaw("CONCAT_WS(' ', Instruc_Nombres, Instruc_Apellidos) LIKE ?", ["%{$search}%"])
                           ->orWhereRaw("CONCAT_WS(' ', Instruc_Apellidos, Instruc_Nombres) LIKE ?", ["%{$search}%"]);
                    });
                });
            })
            ->orderBy('fecha_prestamo', 'desc')
            ->limit(20)
            ->get()
            ->map(function ($prestamo) {
                return [
                    'id' => $prestamo->id,
                    'fecha_prestamo' => $prestamo->fecha_prestamo,
                    'fecha_prestamo_formatted' => Carbon::parse($prestamo->fecha_prestamo)->format('d/m/Y H:i'),
                    'instructor' => [
                        'id' => $prestamo->instructor->id ?? null,
                        'Instruc_Nombres' => $prestamo->instructor->Instruc_Nombres ?? '',
                        'Instruc_Apellidos' => $prestamo->instructor->Instruc_Apellidos ?? '',
                    ],
                    'ambiente' => [
                        'id' => $prestamo->ambiente->id ?? null,
                        'Ambien_Nombre' => $prestamo->ambiente->Ambien_Nombre ?? '',
                    ],
                ];
            });

        return response()->json(['data' => $prestamos]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'instructor_id' => 'required|exists:instructor,id',
            'ambiente_id'   => 'required|exists:ambiente,id',
        ]);

        // ❌ Ambiente ocupado
        if (Ambiente::where('id', $request->ambiente_id)
            ->where('Ambien_Estado', 1)
            ->exists()) {
            return back()->with('error', 'Este ambiente ya se encuentra prestado.');
        }

        // ✅ Crear préstamo
        Prestamo::create([
            'instructor_id'  => $request->instructor_id,
            'ambiente_id'    => $request->ambiente_id,
            'observacion'    => null,
            'estado'         => 1,
            'fecha_prestamo' => Carbon::now(),
        ]);

        // Block ambiente
        Ambiente::where('id', $request->ambiente_id)
            ->update(['Ambien_Estado' => 1]);

        return redirect()
            ->route('prestamos.index')
            ->with('success', 'Préstamo registrado correctamente.');
    }

    public function devolver(Request $request, $id)
    {
        $prestamo = Prestamo::findOrFail($id);

        $prestamo->update([
            'observacion'      => $request->observacion,
            'estado'           => 0,
            'fecha_devolucion' => Carbon::now(),//devuelve una instancia del objeto Carbon con la fecha y hora actuales del sistema
        ]);

        // Release ambiente
        Ambiente::where('id', $prestamo->ambiente_id)
            ->update(['Ambien_Estado' => 0]);

        return response()->json(['success' => true]);
    }
}
