<script setup lang="ts">
import AuthenticatedLayout from
        '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Progress } from '@/components/ui/progress';

// --- Interfaces TypeScript para as props ---
interface WeeklyGoal {
    dayName: string;
    date: string;
    status: 'Batida' | 'Não Batida' | 'Pendente' | 'Ausente';
    required: number;
    approved: number;
}

interface OverallStats {
    totalApprovedSubmissions: number;
    rank: string;
}

interface Props {
    weeklyGoals: WeeklyGoal[];
    overallStats: OverallStats;
}

const props = defineProps<Props>();

// --- Funções Auxiliares de Estilização ---
const statusClass = (status: string) => ({
    'text-green-500': status === 'Batida',
    'text-red-500': status === 'Não Batida',
    'text-yellow-500': status === 'Ausente',
    'text-gray-500': status === 'Pendente',
});

const progressColor = (approved: number, required: number) => {
    if (required === 0) return 'bg-gray-400';
    const percentage = (approved / required) * 100;
    if (percentage >= 100) return 'bg-green-500';
    if (percentage > 50) return 'bg-blue-500';
    return 'bg-yellow-500';
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Minha Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                    <Card>
                        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle class="text-sm font-medium">Ações Totais Aprovadas</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div class="text-2xl font-bold">{{ overallStats.totalApprovedSubmissions }}</div>
                            <p class="text-xs text-muted-foreground">Desde o início</p>
                        </CardContent>
                    </Card>
                    <Card>
                        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle class="text-sm font-medium">Meu Cargo Atual</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div class="text-2xl font-bold">{{ overallStats.rank }}</div>
                            <p class="text-xs text-muted-foreground">Hierarquia da corporação</p>
                        </CardContent>
                    </Card>
                </div>

                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Progresso da Semana</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
                        <Card v-for="goal in weeklyGoals" :key="goal.date">
                            <CardHeader class="pb-2 text-center">
                                <CardTitle class="text-base">{{ goal.dayName }}</CardTitle>
                                <p class="text-xs text-muted-foreground">{{ goal.date }}</p>
                            </CardHeader>
                            <CardContent class="text-center">
                                <div class="text-2xl font-bold mb-2">
                                    {{ goal.approved }}/<span class="text-base text-muted-foreground">{{ goal.required }}</span>
                                </div>
                                <Progress :model-value="(goal.approved / (goal.required || 1)) * 100" class="h-2 mb-2 [&>div]:" :class="progressColor(goal.approved, goal.required)" />
                                <span class="text-xs font-semibold" :class="statusClass(goal.status)">{{ goal.status }}</span>
                            </CardContent>
                        </Card>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
