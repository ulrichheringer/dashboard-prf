<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckInternalRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Primeiro, verifica se o usuário está logado.
        if (!Auth::check()) {
            return redirect('login');
        }

        // Lista de cargos que podem acessar o painel interno.
        $allowedRoles = [
            'Admin',
            'Alto Comando',
            'Baixo Comando',
            'Corregedoria',
            'Supervisão',
        ];

        // Pega o cargo do usuário logado.
        $userRole = Auth::user()->role;

        // Se o cargo do usuário não estiver na lista de permitidos, ele é barrado.
        if (!in_array($userRole, $allowedRoles)) {
            // A função abort() mostra uma página de erro. 403 significa "Acesso Proibido".
            abort(403, 'Acesso não autorizado.');
        }

        // Se chegou até aqui, o usuário tem permissão. Deixa ele passar.
        return $next($request);
    }
}
