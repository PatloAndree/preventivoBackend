<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Imagen extends Model
{
    use HasFactory;

    protected $table = 'revision_imagenes';

    protected $primaryKey = 'id';

    protected $fillable = [
       "id","revision_id","ruta"

    ];

     // Relación inversa (opcional)
    public function revision()
    {
        return $this->belongsTo(Revision::class, 'revision_id', 'id');
    }
    
     /* Query Scopes */
 
}
