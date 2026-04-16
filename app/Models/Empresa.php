<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $fillable = ['nombre','nacionalidad'];
    public function games(){
        return $this->hasMany(Game::class);

    }
}
