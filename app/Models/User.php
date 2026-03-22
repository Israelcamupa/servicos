<?php

// ================================================
// MODEL DE USUÁRIO COM ELOQUENT ORM
// ================================================

namespace App\Models;

// Importar classe base Authenticatable
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// Classe User estende Authenticatable para autenticação
class User extends Authenticatable
{
    // Traits para funcionalidades padrão do Laravel
    use HasApiTokens, HasFactory, Notifiable;

    // ================================================
    // ATRIBUTOS MASS ASSIGNABLE
    // ================================================
    // Campos que podem ser preenchidos via create/update
    protected $fillable = [
        'name',
        'email',
        'password',
        'telefone',
        'ativo',
        'token_recuperacao',
        'token_expiracao',
    ];

    // ================================================
    // ATRIBUTOS HIDDEN
    // ================================================
    // Campos que não aparecem em serializações (JSON)
    protected $hidden = [
        'password',
        'remember_token',
        'token_recuperacao',
    ];

    // ================================================
    // CASTS
    // ================================================
    // Conversão automática de tipos
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'ativo' => 'boolean',
        'token_expiracao' => 'datetime',
    ];
}