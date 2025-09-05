<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\View\View;

class IndexController extends Controller{    /**
     * Lista de middlewares associados a este controller.
     * Aplica 'auth' em todas as rotas exceto a 'login'.
     */
    public function __construct(){
        $this->middleware('auth')->except('login');
    }

    public function loginAdm(): View{
        return view('login',[
            'titlePage' => "Área de Login",
        ]);
    }

    public function dashboard(): View{
        return view('index',[
            'titlePage' => "Dashboard",
        ]);
    }
}
