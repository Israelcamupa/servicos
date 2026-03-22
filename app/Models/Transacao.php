<?php

// ================================================
// MODEL DE TRANSAÇÕES
// ================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transacao extends Model
{
    use HasFactory;

    // Campos preenchíveis
    protected $fillable = [
        'user_id',
        'descricao',
        'montante',
        'tipo',
        'data_transacao',
    ];

    // ================================================
    // RELACIONAMENTOS
    // ================================================
    
    // Uma transação pertence a um usuário
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}