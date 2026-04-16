<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = ['titulo','fecha_lanzamiento','precio','empresa_id'];

    public function empresa(){
        return $this->belongsTo(Empresa::class);
    }
}
