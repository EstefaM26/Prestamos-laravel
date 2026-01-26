<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ambiente extends Model
{
    use HasFactory;


    protected $table = 'ambiente';



    protected $fillable = [
        'Ambien_Nombre',
        'Ambien_Capacidad',
        'Ambien_Foto',
        'Ambien_Observaciones',
        'Ambien_Estado',
        'Tipo_A_id',
    ];

    protected $casts = [
        'Ambien_Estado' => 'boolean',
    ];
}
