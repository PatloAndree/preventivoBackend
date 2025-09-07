<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Revision extends Model
{
    use HasFactory;

    protected $table = 'revisiones';

    protected $primaryKey = 'id';

    protected $fillable = [
       "id", "user_id", "tramo_id", "id_consol", "fecha_revision", "direccion", "distrito", "altura_elemento", "distancia", "coordenada_lat", "coordenada_lng", "tipo_elemento", "estructura", "material_apoyo", "nivel_tension", "estado_estructura", "cantidad_herraje", "estado_herraje", "cantidad_abrazadera", "gasto", "gasto_predicho", "falla", "precision", "especifidad", "rcuadrado", "created_at", "updated_at"

    ];

    public function Tramo()
    {
        return $this->belongsTo(Tramo::class, 'tramo_id', 'id');
    }

    public function User()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
 
    public function imagenes()
    {
         return $this->hasMany(Imagen::class, 'revision_id', 'id');
    }

     /* Query Scopes */
 
}
