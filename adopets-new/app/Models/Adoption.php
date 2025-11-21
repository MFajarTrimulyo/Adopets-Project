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
        return $this->belongsTo(User::class, 'fk_user_id', 'id_user');
    }

    public function animals(){
        return $this->belongsTo(Animal::class, 'fk_animal', 'id_animal');
    }

    public function statuses(){
        return $this->belongsTo(Status::class, 'fk_status', 'id_status');
    }

    // Definisikan prefix untuk tabel ini
    public function getCustomIdPrefix(): string
    {
        return 'ADPTN';
    }
}
