<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { usePage } from '@inertiajs/vue3';
// 👇 1. Importe os novos ícones e os hooks do Vue/Inertia
import { CalendarCheck, CalendarOff, CheckSquare, FileText, LayoutGrid, Send, ShieldX, Users } from 'lucide-vue-next';
import { computed } from 'vue';

// 👇 2. Crie a propriedade computada para os itens de navegação principal
const mainNavItems = computed<NavItem[]>(() => {
    const nav: NavItem[] = [
        {
            title: 'Dashboard',
            href: route('dashboard'),
            icon: LayoutGrid,
        },
        {
            title: 'Enviar Ação',
            href: route('submissions.create'),
            icon: Send,
        },
        {
            title: 'Pedir Ausência',
            href: route('absences.create'),
            icon: CalendarOff,
        },
    ];

    // Pega o cargo do usuário logado
    const userRole = usePage().props.auth.user.role;
    const internalRoles = ['Admin', 'Comando', 'Supervisão', 'Corregedoria'];

    // Se o usuário tiver um cargo interno, adiciona os links do painel
    if (internalRoles.some((role) => userRole.includes(role))) {
        nav.push(
            {
                title: 'Lista de Membros',
                href: route('interno.membros.index'),
                icon: Users,
            },

            {
                title: 'Registrar Membro',
                href: route('interno.membros.create'),
                icon: Users,
            },
            {
                title: 'Aprovações Pendentes',
                href: route('interno.aprovacoes.index'),
                icon: CheckSquare,
            },
            {
                title: 'Gerenciar Ausências',
                href: route('interno.ausencias.index'),
                icon: CalendarCheck,
            },
            {
                title: 'Relatório Semanal',
                href: route('interno.relatorios.semanal'),
                icon: FileText,
            },
            {
                title: 'Blacklist',
                href: route('interno.blacklist.index'),
                icon: ShieldX,
            },
        );
    }

    return nav;
});

// Os itens do rodapé podem continuar estáticos
const footerNavItems: NavItem[] = [];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <!--        <SidebarHeader>-->
        <!--            <SidebarMenu>-->
        <!--                <SidebarMenuItem>-->
        <!--                    <SidebarMenuButton size="lg" as-child>-->
        <!--                        <Link :href="route('dashboard')">-->
        <!--                            <AppLogo />-->
        <!--                        </Link>-->
        <!--                    </SidebarMenuButton>-->
        <!--                </SidebarMenuItem>-->
        <!--            </SidebarMenu>-->
        <!--        </SidebarHeader>-->

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
