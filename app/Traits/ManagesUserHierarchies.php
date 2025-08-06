<?php

namespace App\Traits;

trait ManagesUserHierarchies
{
    /**
     * Define a hierarquia de cargos (patentes), do mais alto para o mais baixo.
     * Este é o ÚNICO lugar que você precisará editar no futuro.
     */
    protected $rankOrder = [
        'Diretor', 'Delegado Geral', 'Delegado', 'Capitão', 'Tenente', 'Sub-Tenente',
        'Aspirante I', 'Aspirante II', 'Aspirante III',
        'Agente de Patrulha', 'Oficial de Trânsito', 'Agente Estagiário'
    ];

    /**
     * Define a hierarquia de permissões (roles), da mais alta para a mais baixa.
     */
    protected $roleOrder = [
        'Admin', 'Alto Comando', 'Baixo Comando', 'Corregedoria', 'Supervisão', 'Membro'
    ];
}
