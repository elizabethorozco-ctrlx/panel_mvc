<?php

namespace App\Models;

use CodeIgniter\Model;

class ImagenModel extends Model
{
    protected $table = 'imagenes';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'usuario_id',
        'nombre_original',
        'nombre_archivo',
        'ruta',
        'fecha_subida'
    ];
}