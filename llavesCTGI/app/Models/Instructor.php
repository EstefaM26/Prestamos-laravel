<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
    use HasFactory;

    protected $table = 'instructor'; // especificar nombre de la tabla

    protected $fillable = [
        'Instruc_Nombres',
        'Instruc_Apellidos',
        'Instruc_Documento',
        'Instruc_EmailInstitucional',
        'Instruc_EmailAlternativo',
        'Instruc_Celular',
        'Instruc_Foto',
        'Instruc_Estado',
        'Tipo_vinculacion_id',
        'area_id',
    ];
}
