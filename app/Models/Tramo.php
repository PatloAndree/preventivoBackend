<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tramo extends Model
{
    use HasFactory;

    protected $table = 'tramos';

    protected $primaryKey = 'id';

    protected $fillable = [
       "id","nombre"

    ];

     /* Query Scopes */
 
}
