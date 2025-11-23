<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasCustomId; // Import Trait

class Report extends Model
{
    use HasCustomId; // Gunakan Trait

    public $incrementing = false;
    protected $keyType = 'char';
    protected $primaryKey = 'id_report';

    protected $guarded = [];

    public function users(){
        return $this->belongsTo(User::class);
    }

    public function animal_types(){
        return $this->belongsTo(AnimalType::class);
    }

    public function statuses(){
        return $this->belongsTo(Status::class);
    }

    // Definisikan prefix untuk tabel ini
    public function getCustomIdPrefix(): string
    {
        return 'RPT';
    }
}
