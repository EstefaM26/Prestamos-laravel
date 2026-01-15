<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ReportesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index()
{
    $reportes = DB::table('prestamo as p')
        ->join('instructor as i', 'p.instructor_id', '=', 'i.id')
        ->join('ambiente as a', 'p.ambiente_id', '=', 'a.id')
        ->whereNotNull('p.fecha_devolucion')
        ->select(
            'i.Instruc_Nombres',
            'i.Instruc_Apellidos',
            'a.Ambien_Nombre',
            'p.fecha_prestamo',
            'p.fecha_devolucion',
            'p.observacion'
        )
        ->orderBy('p.fecha_prestamo', 'desc')
        ->paginate(10); //  10 registros por página

    return view('reportes.index', compact('reportes'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function search(Request $request)
{
    $q = trim($request->q ?? '');
    $desde = $request->input('desde');
    $tipo = $request->input('tipo', 'instructor'); // Nuevo parámetro: 'instructor' o 'ambiente'
    $palabras = array_values(array_filter(preg_split('/\s+/', $q)));

    if (empty($palabras) && empty($desde)) {
        return response()->json(['data' => []]);
    }

    $reportes = DB::table('prestamo as p')
        ->join('instructor as i', 'p.instructor_id', '=', 'i.id')
        ->join('ambiente as a', 'p.ambiente_id', '=', 'a.id')
        ->whereNotNull('p.fecha_devolucion')
        ->when(!empty($desde), function ($query) use ($desde) {
            $query->whereDate('p.fecha_prestamo', '>=', $desde)
                  ->whereDate('p.fecha_prestamo', '<=', now()->toDateString());
        })
        ->when(!empty($palabras), function ($query) use ($palabras, $tipo) {
            $query->where(function ($query) use ($palabras, $tipo) {
                foreach ($palabras as $palabra) {
                    if ($tipo === 'ambiente') {
                        // Para ambientes, si es numérico, buscar coincidencia exacta con "Ambiente X"
                        if (is_numeric($palabra)) {
                            $query->where('a.Ambien_Nombre', '=', "Ambiente {$palabra}");
                        } else {
                            $query->where('a.Ambien_Nombre', 'LIKE', "%{$palabra}%");
                        }
                    } else {
                        // Para instructores, buscar en nombres, apellidos o documento
                        $query->where(function ($q) use ($palabra) {
                            $q->where('i.Instruc_Nombres', 'LIKE', "%{$palabra}%")
                              ->orWhere('i.Instruc_Apellidos', 'LIKE', "%{$palabra}%")
                              ->orWhere('i.Instruc_Documento', 'LIKE', "%{$palabra}%");
                        });
                    }
                }
            });
        })
        ->select(
            'i.Instruc_Nombres',
            'i.Instruc_Apellidos',
            'a.Ambien_Nombre',
            'p.fecha_prestamo',
            'p.fecha_devolucion',
            'p.observacion'
        )
        ->orderBy('p.fecha_prestamo', 'desc')
        ->get();

    return response()->json(['data' => $reportes]);
}

}
