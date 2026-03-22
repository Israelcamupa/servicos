<?php

// ================================================
// CONTROLADOR DO DASHBOARD
// ================================================

namespace App\Http\Controllers;

use App\Models\Transacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // ================================================
    // EXIBIR DASHBOARD
    // ================================================
    public function index()
    {
        // Obter usuário autenticado
        $user = Auth::user();

        // Calcular totais
        $total_receitas = Transacao::where('user_id', $user->id)
            ->where('tipo', 'receita')
            ->sum('montante');

        $total_despesas = Transacao::where('user_id', $user->id)
            ->where('tipo', 'despesa')
            ->sum('montante');

        $total_geral = $total_receitas - $total_despesas;

        // Obter transações recentes
        $transacoes = Transacao::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Retornar view com dados
        return view('dashboard.index', compact('total_receitas', 'total_despesas', 'total_geral', 'transacoes'));
    }
}