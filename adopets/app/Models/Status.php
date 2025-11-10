<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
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
