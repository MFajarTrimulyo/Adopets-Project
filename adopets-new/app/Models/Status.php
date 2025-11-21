<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{

    protected $primaryKey = 'id_status';
    public function animals(){
        return $this->hasMany(Animal::class, 'fk_status');
    }

    public function adoptions(){
        return $this->hasMany(Adoption::class, 'fk_status');
    }

    public function reports(){
        return $this->hasMany(Report::class, 'fk_status');
    }
}
