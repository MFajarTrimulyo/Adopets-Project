<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasCustomId; // Import Trait

class Animal extends Model
{
    use HasCustomId; // Gunakan Trait

    public $incrementing = false;
    protected $keyType = 'char';
    protected $primaryKey = 'id_animal';

    protected $guarded = [];

    public function animal_types(){
        return $this->belongsTo(AnimalType::class, 'fk_animal_type');
    }

    public function statuses(){
        return $this->belongsTo(Status::class, 'fk_status');
    }

    public function adoptions(){
        return $this->hasMany(Adoption::class, 'fk_animal');
    }

    // Definisikan prefix untuk tabel ini
    public function getCustomIdPrefix(): string
    {
        return 'ANML';
    }
}
