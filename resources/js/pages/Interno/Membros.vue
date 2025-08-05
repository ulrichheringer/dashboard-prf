<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';

// --- DEFINIÇÃO DE TIPOS ATUALIZADA ---
// A interface agora espera o array 'weekly_status' que o controller envia.
interface WeeklyStatus {
    date: string;
    status: string;
}

interface Membro {
    id: number;
    name: string;
    rank: string;
    weekly_status: WeeklyStatus[];
}

interface Props {
    membros: Membro[];
    dataSemana: {
        inicio: string;
        fim: string;
    };
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Membros',
        href: route('interno.membros.index'),
    },
];

// Função simples para dar uma cor diferente para cada status.
const statusClass = (status: string): string => {
    switch (status) {
        case 'Batida':
            return 'font-semibold text-green-500';
        case 'Não Batida':
            return 'font-semibold text-red-500';
        case 'Ausente':
            return 'font-semibold text-yellow-500';
        case 'Pendente':
            return 'font-semibold text-blue-500';
        default: // Para o status '-'
            return 'text-gray-400';
    }
};
</script>

<template>
    <Head title="Lista de Membros" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl bg-background/80 p-4 dark:bg-background/90">
            <div class="rounded-lg border p-4">
                <h3 class="mb-4 text-lg font-medium">Visão da Semana: {{ dataSemana.inicio }} até {{ dataSemana.fim }}</h3>

                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead class="w-[50px]">ID</TableHead>
                            <TableHead class="min-w-[200px]">Nome</TableHead>
                            <TableHead class="min-w-[150px]">Cargo</TableHead>
                            <TableHead class="w-[60px] text-center">Seg</TableHead>
                            <TableHead class="w-[60px] text-center">Ter</TableHead>
                            <TableHead class="w-[60px] text-center">Qua</TableHead>
                            <TableHead class="w-[60px] text-center">Qui</TableHead>
                            <TableHead class="w-[60px] text-center">Sex</TableHead>
                            <TableHead class="w-[60px] text-center">Sab</TableHead>
                            <TableHead class="w-[60px] text-center">Dom</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="membro in membros" :key="membro.id">
                            <TableCell>{{ membro.id }}</TableCell>
                            <TableCell class="font-medium">{{ membro.name }}</TableCell>
                            <TableCell>{{ membro.rank }}</TableCell>

                            <TableCell v-for="day in membro.weekly_status" :key="day.date" class="text-center">
                                <span :class="statusClass(day.status)">
                                    {{ day.status }}
                                </span>
                            </TableCell>
                        </TableRow>

                        <TableRow v-if="membros.length === 0">
                            <TableCell :colspan="10" class="h-24 text-center"> Nenhum membro encontrado. </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </div>
    </AppLayout>
</template>
