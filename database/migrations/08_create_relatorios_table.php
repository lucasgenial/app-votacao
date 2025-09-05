<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('relatorios', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->foreignId('evento_id')->constrained()->onDelete('cascade');
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->enum('tipo', ['like', 'dislike', 'saldo']);
            $table->date('inicio');
            $table->date('fim');
            $table->string('caminho_html')->nullable(); // caminho da página HTML salva
            $table->string('caminho_pdf')->nullable(); // PDF gerado da versão HTML
            $table->string('caminho_zip')->nullable(); // Caminho do arquivo ZIP
            $table->string('slug')->unique();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('relatorios');
    }
};
