<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { Button } from '@/components/ui/button';
import { Pencil, Trash2 } from 'lucide-vue-next';
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from '@/components/ui/alert-dialog';
import { ref } from 'vue';

// Interface atualizada para receber as flags de permissão
interface Membro {
    id: number;
    name: string;
    rank: string;
    weekly_status: { date: string; status: string; }[];
    can_edit: boolean;
    can_delete: boolean;
}
defineProps<{ membros: Membro[]; dataSemana: { inicio: string; fim: string; }; }>();

const confirmingUserDeletion = ref(false);
const userToDelete = ref<number | null>(null);

const confirmUserDeletion = (id: number) => {
    userToDelete.value = id;
    confirmingUserDeletion.value = true;
};

const deleteUser = () => {
    if (userToDelete.value) {
        router.delete(route('interno.membros.destroy', userToDelete.value), {
            preserveScroll: true,
            onSuccess: () => { confirmingUserDeletion.value = false; },
        });
    }
};

const statusClass = (status: string): string => {
    switch (status) {
        case 'Batida': return 'font-semibold text-green-500';
        case 'Não Batida': return 'font-semibold text-red-500';
        case 'Ausente': return 'font-semibold text-yellow-500';
        case 'Pendente': return 'font-semibold text-blue-500';
        default: return 'text-gray-400';
    }
};
</script>

<template>
    <Head title="Lista de Membros" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl bg-background/80 p-4 dark:bg-background/90">
            <div class="rounded-lg border p-4">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h3 class="text-lg font-medium">Visão da Semana: {{ dataSemana.inicio }} até {{ dataSemana.fim }}</h3>
                    </div>
                    <div>
                        <Button as-child>
                            <Link :href="route('interno.membros.create')">Cadastrar Novo Membro</Link>
                        </Button>
                    </div>
                </div>

                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead class="w-[50px]">ID</TableHead>
                            <TableHead class="min-w-[150px]">Nome</TableHead>
                            <TableHead class="min-w-[150px]">Cargo</TableHead>
                            <TableHead class="w-[60px] text-center">Seg</TableHead>
                            <TableHead class="w-[60px] text-center">Ter</TableHead>
                            <TableHead class="w-[60px] text-center">Qua</TableHead>
                            <TableHead class="w-[60px] text-center">Qui</TableHead>
                            <TableHead class="w-[60px] text-center">Sex</TableHead>
                            <TableHead class="w-[60px] text-center">Sab</TableHead>
                            <TableHead class="w-[60px] text-center">Dom</TableHead>
                            <TableHead class="text-right">Ações</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="membro in membros" :key="membro.id">
                            <TableCell>{{ membro.id }}</TableCell>
                            <TableCell class="font-medium">{{ membro.name }}</TableCell>
                            <TableCell>{{ membro.rank }}</TableCell>
                            <TableCell v-for="day in membro.weekly_status" :key="day.date" class="text-center">
                                <span :class="statusClass(day.status)">{{ day.status }}</span>
                            </TableCell>
                            <TableCell class="text-right">
                                <!-- Contêiner Flexbox com altura fixa para garantir alinhamento vertical consistente -->
                                <div
                                    class="flex items-center justify-end gap-2 h-8">
                                    <!-- Botão de Editar só aparece se a permissão for verdadeira -->
                                    <Button v-if="membro.can_edit" as-child variant="outline" size="icon">
                                        <Link :href="route('interno.membros.edit', membro.id)">
                                            <Pencil class="h-4 w-4" />
                                        </Link>
                                    </Button>
                                    <!-- Botão de Deletar só aparece se a permissão for verdadeira -->
                                    <Button v-if="membro.can_delete" @click="confirmUserDeletion(membro.id)" variant="destructive" size="icon">
                                        <Trash2 class="h-4 w-4" />
                                    </Button>
                                </div>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </div>

        <!-- Diálogo de Confirmação de Exclusão -->
        <AlertDialog :open="confirmingUserDeletion" @update:open="confirmingUserDeletion = $event">
            <AlertDialogContent>
                <AlertDialogHeader>
                    <AlertDialogTitle>Você tem certeza absoluta?</AlertDialogTitle>
                    <AlertDialogDescription>
                        Essa ação não pode ser desfeita. Isso irá deletar permanentemente o membro e todos os seus dados associados.
                    </AlertDialogDescription>
                </AlertDialogHeader>
                <AlertDialogFooter>
                    <AlertDialogCancel>Cancelar</AlertDialogCancel>
                    <AlertDialogAction @click="deleteUser" class="bg-destructive text-destructive-foreground hover:bg-destructive/90">
                        Sim, deletar membro
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>
    </AppLayout>
</template>
