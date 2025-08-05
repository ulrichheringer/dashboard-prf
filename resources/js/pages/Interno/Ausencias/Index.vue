<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow
} from '@/components/ui/table';
import { Button } from '@/components/ui/button';
import { format } from 'date-fns';

interface Absence {
    id: number;
    start_date: string;
    end_date: string;
    reason: string;
    user: { name: string; };
}

defineProps<{ absences: Absence[] }>();

const approve = (id: number) => {
    // --- TESTE DE DIAGNÓSTICO ---
    console.log(`Tentando aprovar ausência com ID: ${id}`);
    const targetRoute = route('interno.ausencias.approve', id);
    console.log(`Rota resolvida para: ${targetRoute}`);

    // Se a rota for encontrada, envia a requisição.
    if (targetRoute) {
        router.patch(targetRoute, {}, {
            preserveScroll: true,
        });
    } else {
        console.error("ERRO: A rota 'interno.ausencias.approve' não foi encontrada!");
    }
};

const deny = (id: number) => {
    // --- TESTE DE DIAGNÓSTICO ---
    console.log(`Tentando negar ausência com ID: ${id}`);
    const targetRoute = route('interno.ausencias.deny', id);
    console.log(`Rota resolvida para: ${targetRoute}`);

    // Se a rota for encontrada, envia a requisição.
    if (targetRoute) {
        router.patch(targetRoute, {}, {
            preserveScroll: true,
        });
    } else {
        console.error("ERRO: A rota 'interno.ausencias.deny' não foi encontrada!");
    }
};
</script>

<template>
    <Head title="Gerenciar Ausências" />
    <AppLayout>
        <div
            class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 bg-background/80 dark:bg-background/90">
            <div class="rounded-lg border p-4">
                <h3 class="text-lg font-medium mb-4">
                    Pedidos de Ausência
                    Pendentes</h3>
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Membro
                            </TableHead>
                            <TableHead>Período
                            </TableHead>
                            <TableHead>Motivo
                            </TableHead>
                            <TableHead
                                class="text-right">
                                Ações
                            </TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow
                            v-for="absence in absences"
                            :key="absence.id">
                            <TableCell
                                class="font-medium">
                                {{ absence.user.name }}
                            </TableCell>
                            <TableCell>
                                {{ format(new Date(absence.start_date), 'dd/MM/yyyy') }} -
                                {{ format(new Date(absence.end_date), 'dd/MM/yyyy') }}
                            </TableCell>
                            <TableCell
                                class="max-w-xs truncate"
                                :title="absence.reason">
                                {{ absence.reason }}
                            </TableCell>
                            <TableCell
                                class="text-right space-x-2">
                                <Button
                                    @click="deny(absence.id)"
                                    variant="destructive"
                                    size="sm">
                                    Negar
                                </Button>
                                <Button
                                    @click="approve(absence.id)"
                                    variant="default"
                                    size="sm">
                                    Aprovar
                                </Button>
                            </TableCell>
                        </TableRow>
                        <TableRow
                            v-if="absences.length === 0">
                            <TableCell
                                :colspan="4"
                                class="h-24 text-center">
                                Nenhum pedido de
                                ausência pendente.
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </div>
    </AppLayout>
</template>
