<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnimalType extends Model
{
    protected $primaryKey = 'id_animal_type';

    protected $guarded = [];
    
    public function animals(){
        return $this->hasMany(Animal::class, 'fk_animal_type');
    }

    public function reports(){
        return $this->hasMany(Report::class, 'fk_animal_type');
    }
}
