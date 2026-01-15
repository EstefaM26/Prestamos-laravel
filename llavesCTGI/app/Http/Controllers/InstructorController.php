<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use Illuminate\Http\Request;

class InstructorController extends Controller
{
    public function index(Request $request)
    {
        $search = trim(preg_replace('/\s+/', ' ', $request->get('q', '')));
        $status = $request->get('status');

        $instructors = Instructor::query()
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('Instruc_Nombres', 'LIKE', "%{$search}%")
                      ->orWhere('Instruc_Apellidos', 'LIKE', "%{$search}%")
                      ->orWhere('Instruc_Documento', 'LIKE', "%{$search}%")
                      ->orWhere('Instruc_EmailInstitucional', 'LIKE', "%{$search}%")
                      ->orWhere('Instruc_Celular', 'LIKE', "%{$search}%")
                      ->orWhereRaw(
                          "CONCAT_WS(' ', Instruc_Nombres, Instruc_Apellidos) LIKE ?",
                          ["%{$search}%"]
                      )
                      ->orWhereRaw(
                          "CONCAT_WS(' ', Instruc_Apellidos, Instruc_Nombres) LIKE ?",
                          ["%{$search}%"]
                      );
                });
            })
            ->when($status !== null, function ($query) use ($status) {
                return $query->where('Instruc_Estado', $status);
            })
            ->paginate(6); 

        return view('instructores.index', compact('instructors', 'search', 'status'));
    }



    public function search(Request $request)
    {
        $q = trim(preg_replace('/\s+/', ' ', $request->q));

        $instructors = Instructor::where(function ($query) use ($q) {
                $query->where('Instruc_Nombres', 'like', "%$q%")
                    ->orWhere('Instruc_Apellidos', 'like', "%$q%")
                    ->orWhere('Instruc_Documento', 'like', "%$q%")
                    ->orWhere('Instruc_EmailInstitucional', 'like', "%$q%")
                    ->orWhere('Instruc_Celular', 'like', "%$q%")
                    ->orWhereRaw(
                        "CONCAT_WS(' ', Instruc_Nombres, Instruc_Apellidos) LIKE ?",
                        ["%{$q}%"]
                    )
                    ->orWhereRaw(
                        "CONCAT_WS(' ', Instruc_Apellidos, Instruc_Nombres) LIKE ?",
                        ["%{$q}%"]
                    );
            })
            ->limit(20) // ⚠️ importante para performance
            ->get([
                'id',
                'Instruc_Nombres',
                'Instruc_Apellidos',
                'Instruc_Documento',
                'Instruc_EmailInstitucional',
                'Instruc_Celular',
                'Instruc_Estado',
            ]);

        return response()->json(['data' => $instructors]);
    }
}
