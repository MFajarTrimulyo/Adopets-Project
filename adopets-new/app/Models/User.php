<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Traits\HasCustomId; // Import Trait

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    use HasCustomId; // Gunakan Trait

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    public $incrementing = false;
    protected $keyType = 'char';
    protected $primaryKey = 'id_user';

    // Definisikan prefix untuk tabel ini
    public function getCustomIdPrefix(): string
    {
        return 'USR';
    }

    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'telp_number',
        'address',
        'fk_role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // 'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function roles(){
        return $this->belongsTo(Role::class, 'fk_role');
    }

    public function adoptions(){
        return $this->hasMany(Adoption::class, 'fk_user_id');
    }

    public function reports(){
        return $this->hasMany(Report::class, 'fk_user_id');
    }
}
