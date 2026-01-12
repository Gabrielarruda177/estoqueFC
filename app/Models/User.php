<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_photo',
    ];

    // --- NOSSAS FUNÇÕES DE NÍVEL (CORRIGIDAS) ---

    // 1. Verifica se é o Dono supremo
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // 2. Verifica se é Gerente (ESTA ERA A QUE FALTAVA)
    public function isManager()
    {
        return $this->role === 'gerente';
    }

    // 3. Verifica se é Gerente OU Dono (Quem pode editar produtos)
    public function isManagerOrAdmin()
    {
        return in_array($this->role, ['admin', 'gerente']);
    }

    // -------------------------------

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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}   