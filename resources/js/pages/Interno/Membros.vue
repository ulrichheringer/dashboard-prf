<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table'; // Verifique se o caminho para 'ui' está correto
import { addDays, parseISO } from 'date-fns';

// --- DEFINIÇÃO DE TIPOS PARA O TYPESCRIPT ---
interface DailyGoal {
    date: string; // ex: "2025-07-28"
    status: 'Batida' | 'Não Batida' | 'Pendente' | 'Ausente';
}

interface Membro {
    id: number;
    name: string;
    rank: string;
    daily_goals: DailyGoal[];
}

interface Props {
    membros: Membro[];
    dataSemana: {
        inicio: string; // ex: "28/07/2025"
        fim: string;
    };
}

// --- PROPS RECEBIDAS DO CONTROLLER ---
const props = defineProps<Props>();

// Breadcrumbs para o layout
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Membros',
        href: '/painel-interno/membros',
    },
];

// Dias da semana para o cabeçalho da tabela
const weekDays = ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sab', 'Dom'];

/**
 * Encontra o status da meta para um dia específico da semana.
 * @param memberGoals - O array de metas do membro.
 * @param dayIndex - O índice do dia da semana (0 para Segunda, 1 para Terça, etc.).
 * @returns O status da meta ou '-' se não for encontrada.
 */
const getGoalStatusForDay = (memberGoals: DailyGoal[], dayIndex: number): string => {
    const startOfWeekDate = parseISO(props.dataSemana.inicio);
    const targetDate = addDays(startOfWeekDate, dayIndex);

    const targetDateString = targetDate.getFullYear() + '-' +
        String(targetDate.getMonth() + 1).padStart(2, '0') + '-' +
        String(targetDate.getDate()).padStart(2, '0');

    const goal = memberGoals.find(g => {
        // 👇 ESTE CONSOLE.LOG É A CHAVE 👇
        if (g) {
            console.log({
                'Data alvo (calculada no Vue)': targetDateString,
                'Data da meta (vinda do banco)': g.date,
                'São iguais?': g.date === targetDateString
            });
        }
        return g.date === targetDateString;
    });

    return goal ? goal.status : '-';
};

/**
 * Retorna uma classe CSS com base no status da meta para estilização.
 */
const statusClass = (status: string): string => {
    switch (status) {
        case 'Batida':
            return 'font-semibold text-green-500';
        case 'Não Batida':
            return 'font-semibold text-red-500';
        case 'Ausente':
            return 'font-semibold text-yellow-500';
        default:
            return 'text-gray-400';
    }
};
</script>

<template>
    <Head title="Membros" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 bg-background/80 dark:bg-background/90 overflow-x-auto">

            <div class="border rounded-lg p-4">
                <h3 class="text-lg font-medium mb-4">
                    Visão da Semana: {{ dataSemana.inicio }} até {{ dataSemana.fim }}
                </h3>

                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead class="w-[50px]">ID</TableHead>
                            <TableHead class="min-w-[200px]">Nome</TableHead>
                            <TableHead class="min-w-[150px]">Cargo</TableHead>
                            <TableHead v-for="day in weekDays" :key="day" class="text-center w-[60px]">
                                {{ day }}
                            </TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="membro in membros" :key="membro.id">
                            <TableCell>{{ membro.id }}</TableCell>
                            <TableCell class="font-medium">{{ membro.name }}</TableCell>
                            <TableCell>{{ membro.rank }}</TableCell>

                            <TableCell v-for="(day, index) in weekDays" :key="day" class="text-center">
                                <span :class="statusClass(getGoalStatusForDay(membro.daily_goals, index))">
                                    {{ getGoalStatusForDay(membro.daily_goals, index) }}
                                </span>
                            </TableCell>
                        </TableRow>

                        <TableRow v-if="membros.length === 0">
                            <TableCell :colspan="10" class="h-24 text-center">
                                Nenhum membro encontrado.
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </div>
    </AppLayout>
</template>
