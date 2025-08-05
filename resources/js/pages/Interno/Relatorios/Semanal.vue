<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';

interface MembroRelatorio {
    id: number;
    name: string;
    rank: string;
    meta_semanal: number;
    prints_aprovados: number;
    dias_ausencia: number;
    desempenho: string;
}

defineProps<{
    relatorio: MembroRelatorio[];
    periodo: {
        inicio: string;
        fim: string;
    };
}>();

const desempenhoClass = (status: string) => {
    switch(status) {
        case 'Excelente': return 'text-green-500';
        case 'Bom': return 'text-blue-500';
        case 'Regular': return 'text-yellow-500';
        case 'Insuficiente': return 'text-red-500';
        default: return 'text-gray-400';
    }
}
</script>

<template>
    <Head title="Relatório Semanal" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 bg-background/80 dark:bg-background/90">
            <div class="rounded-lg border p-4">
                <h3 class="text-lg font-medium">Relatório de Desempenho Semanal</h3>
                <p class="text-sm text-muted-foreground mb-4">
                    Período de Análise: {{ periodo.inicio }} até {{ periodo.fim }}
                </p>

                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Membro</TableHead>
                            <TableHead>Cargo</TableHead>
                            <TableHead>Meta da Semana</TableHead>
                            <TableHead>Prints Aprovados</TableHead>
                            <TableHead>Dias de Ausência</TableHead>
                            <TableHead>Desempenho Final</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="membro in relatorio" :key="membro.id">
                            <TableCell class="font-medium">{{ membro.name }}</TableCell>
                            <TableCell>{{ membro.rank }}</TableCell>
                            <TableCell>{{ membro.meta_semanal }}</TableCell>
                            <TableCell>{{ membro.prints_aprovados }}</TableCell>
                            <TableCell>{{ membro.dias_ausencia }}</TableCell>
                            <TableCell class="font-semibold" :class="desempenhoClass(membro.desempenho)">
                                {{ membro.desempenho }}
                            </TableCell>
                        </TableRow>
                        <TableRow v-if="relatorio.length === 0">
                            <TableCell :colspan="6" class="h-24 text-center">
                                Nenhum membro encontrado para gerar o relatório.
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </div>
    </AppLayout>
</template>
