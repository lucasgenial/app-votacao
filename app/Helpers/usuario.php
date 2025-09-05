<?php

use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;

if (!function_exists('usuarioLogado')) {
    /**
     * Retorna o usuário autenticado ou null
     *
     * @return Usuario|null
     */
    function usuarioLogado(): ?Usuario{
        return Auth::check() ? Auth::user() : redirect()->route('get.login')
            ->withErrors(['erro-autenticacao' => 'Você precisa estar logado para acessar esta página.']);
    }
}

if (!function_exists('nomeUsuario')) {
    /**
     * Retorna o nome do usuário autenticado ou "Visitante"
     */
    function nomeUsuario(): string{
        return Auth::check() ? Auth::user()->nome : 'Visitante';
    }
}

if (!function_exists('idUsuario')) {
    /**
     * Retorna o ID do usuário autenticado ou null
     */
    function idUsuario(): ?int{
        return Auth::check() ? Auth::user()->id : null;
    }
}
