<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('votos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('acervo_id')->constrained()->onDelete('cascade');
            $table->string('cpf'); // pode ser hasheado depois
            $table->enum('tipo', ['like', 'dislike', 'em_branco']);
            $table->ipAddress('ip')->nullable();
            $table->text('user_agent')->nullable(); // navegador e tipo de aparelho
            $table->timestamps();

            $table->unique(['acervo_id', 'cpf']); // garante 1 voto por acervo
        });
    }

    public function down(): void {
        Schema::dropIfExists('votos');
    }
};
