<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { Button } from '@/components/ui/button';
import { format } from 'date-fns';

// Tipagem dos dados que recebemos do controller
interface Submission {
    id: number;
    created_at: string;
    user: {
        name: string;
        rank: string;
    };
    action_type: {
        name: string;
    };
}
const props = defineProps<{
    submissions: Submission[];
}>();


console.log(props.submissions)
</script>

<template>
    <Head title="Aprovações Pendentes" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 bg-background/80 dark:bg-background/90 overflow-x-auto">
            <div class="border rounded-lg p-4">
                <h3 class="text-lg font-medium mb-4">
                    Aprovações Pendentes
                </h3>

                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Membro</TableHead>
                            <TableHead>Cargo</TableHead>
                            <TableHead>Tipo da Ação</TableHead>
                            <TableHead>Data de Envio</TableHead>
                            <TableHead class="text-right">Ação</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                            <TableRow v-for="submission in submissions" :key="submission.id">
                                <TableCell class="font-medium">{{ submission.user?.name ?? 'Usuário Removido' }}</TableCell>
                                <TableCell>{{ submission.user?.rank ?? 'N/A' }}</TableCell>

                                <TableCell>{{
                                        submission.action_type?.name ?? 'Ação Removida'
                                    }}</TableCell>

                                <TableCell>{{ format(new Date(submission.created_at), 'dd/MM/yyyy HH:mm') }}</TableCell>
                                <TableCell class="text-right">
                                    <Button as-child variant="outline" size="sm">
                                        <Link :href="`/painel-interno/aprovacoes/${submission.id}`">Analisar</Link>
                                    </Button>
                                </TableCell>
                            </TableRow>
                        <TableRow v-if="submissions.length === 0">
                            <TableCell :colspan="5" class="h-24 text-center">
                                Nenhuma submissão pendente. Bom trabalho!
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </div>
    </AppLayout>
</template>
