<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    use HasFactory;

    protected $table = 'prestamo';

    protected $fillable = [
        'instructor_id',
        'ambiente_id',
        'observacion',
        'estado',
        'fecha_prestamo',
        'fecha_devolucion',
    ];

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    public function ambiente()
    {
        return $this->belongsTo(Ambiente::class);
    }
}
