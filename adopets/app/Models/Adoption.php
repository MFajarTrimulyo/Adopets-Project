<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasCustomId; // Import Trait

class Adoption extends Model
{
    use HasCustomId; // Gunakan Trait

    public $incrementing = false;
    protected $keyType = 'char';
    protected $primaryKey = 'id_adoption';

    protected $guarded = [];

    public function users(){
        return $this->belongsTo(User::class);
    }

    public function animals(){
        return $this->belongsTo(Animal::class);
    }

    public function statuses(){
        return $this->belongsTo(Status::class);
    }

    // Definisikan prefix untuk tabel ini
    public function getCustomIdPrefix(): string
    {
        return 'ADPTN';
    }
}
