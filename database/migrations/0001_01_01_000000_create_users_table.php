<?php

// ================================================
// MIGRAÇÃO PARA ATUALIZAR TABELA DE USUÁRIOS
// ================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Classe de migração
return new class extends Migration
{
    // ================================================
    // MÉTODO UP: CRIAR/ATUALIZAR TABELAS
    // ================================================
    public function up(): void
    {
        // Atualizar tabela de usuários existente
        Schema::table('users', function (Blueprint $table) {
            // Adicionar campo de telefone
            $table->string('telefone')->nullable()->after('email');
            // Adicionar campo de status ativo
            $table->boolean('ativo')->default(true)->after('telefone');
            // Adicionar campo de token de recuperação
            $table->string('token_recuperacao')->nullable()->after('ativo');
            // Adicionar data de expiração do token
            $table->timestamp('token_expiracao')->nullable()->after('token_recuperacao');
            // Remover campo remember_token padrão se não for usar
            // $table->dropColumn('remember_token'); 
        });

        // Criar tabela de transações
        Schema::create('transacoes', function (Blueprint $table) {
            $table->id(); // ID auto incremento
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Chave estrangeira
            $table->string('descricao'); // Descrição da transação
            $table->decimal('montante', 15, 2); // Valor monetário
            $table->enum('tipo', ['receita', 'despesa']); // Tipo de transação
            $table->date('data_transacao'); // Data da transação
            $table->timestamps(); // Created at e Updated at
        });

        // Criar tabela de parceiros
        Schema::create('parceiros', function (Blueprint $table) {
            $table->id(); // ID auto incremento
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Usuário que cadastrou
            $table->string('nome_empresa'); // Nome fantasia
            $table->string('razao_social'); // Razão social
            $table->string('cnpj')->nullable(); // CNPJ/NIF
            $table->string('telefone'); // Telefone
            $table->string('email'); // Email corporativo
            $table->string('area_atuacao'); // Área de atuação
            $table->text('endereco'); // Endereço completo
            $table->string('site')->nullable(); // Site da empresa
            $table->string('responsavel'); // Nome do responsável
            $table->boolean('ativo')->default(true); // Status do parceiro
            $table->timestamps(); // Timestamps
        });

        // Criar tabela de logs de recuperação
        Schema::create('recuperacao_logs', function (Blueprint $table) {
            $table->id(); // ID auto incremento
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Usuário
            $table->string('email_enviado'); // Email enviado
            $table->string('ip_address')->nullable(); // IP da solicitação
            $table->text('user_agent')->nullable(); // Navegador
            $table->timestamps(); // Timestamps
        });
    }

    // ================================================
    // MÉTODO DOWN: REVERTER MIGRAÇÕES
    // ================================================
    public function down(): void
    {
        // Dropar tabelas na ordem inversa
        Schema::dropIfExists('recuperacao_logs');
        Schema::dropIfExists('parceiros');
        Schema::dropIfExists('transacoes');
        
        // Reverter alterações na tabela users
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['telefone', 'ativo', 'token_recuperacao', 'token_expiracao']);
        });
    }
};