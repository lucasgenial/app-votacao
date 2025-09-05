<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificaSessaoMiddleware{

    public function handle(Request $request, Closure $next): Response{
        // Lista de rotas que não precisam de autenticação
        $routasIgnoradas = [
            'login',          // rota do formulário de login (ex: route('login'))
            'get.login',      // ou 'get.login', se for esse o nome
            'post.login',     // se houver uma rota para processar o login
            'logout',         // evite proteger a própria rota de logout
            'votacao',        // rota de votação, se não precisar de autenticação
            'sairApp',        // rota de logout do admin
        ];

        if (in_array($request->route()?->getName(), $routasIgnoradas)) {
            return $next($request);
        }

        // Se o usuário não estiver autenticado
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Sessão expirada.'], 401);
            }

            return redirect()->route('get.login')->with('aviso', 'Sua sessão expirou.');
        }

        return $next($request);
    }
}
