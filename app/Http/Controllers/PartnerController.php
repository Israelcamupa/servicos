<?php

// ================================================
// CONTROLADOR DE PARCEIROS
// ================================================

namespace App\Http\Controllers;

use App\Models\Parceiro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartnerController extends Controller
{
    // ================================================
    // EXIBIR FORMULÁRIO DE CADASTRO DE PARCEIRO
    // ================================================
    public function create()
    {
        return view('parceiros.create');
    }

    // ================================================
    // SALVAR PARCEIRO
    // ================================================
    public function store(Request $request)
    {
        // Validar dados
        $validated = $request->validate([
            'nome_empresa' => 'required|string|max:255',
            'razao_social' => 'required|string|max:255',
            'cnpj' => 'nullable|string|max:20',
            'telefone' => 'required|string|max:20',
            'email' => 'required|email',
            'area_atuacao' => 'required|string',
            'endereco' => 'required|string',
            'site' => 'nullable|url',
            'responsavel' => 'required|string|max:255',
        ]);

        // Criar parceiro
        Parceiro::create([
            'user_id' => Auth::id(),
            'nome_empresa' => $validated['nome_empresa'],
            'razao_social' => $validated['razao_social'],
            'cnpj' => $validated['cnpj'],
            'telefone' => $validated['telefone'],
            'email' => $validated['email'],
            'area_atuacao' => $validated['area_atuacao'],
            'endereco' => $validated['endereco'],
            'site' => $validated['site'],
            'responsavel' => $validated['responsavel'],
            'ativo' => true,
        ]);

        // Redirecionar com sucesso
        return redirect()->route('parceiros.index')->with('success', 'Parceiro cadastrado com sucesso!');
    }

    // ================================================
    // LISTAR PARCEIROS
    // ================================================
    public function index()
    {
        $parceiros = Parceiro::where('user_id', Auth::id())->paginate(10);
        return view('parceiros.index', compact('parceiros'));
    }
}