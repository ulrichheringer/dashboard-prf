<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Button } from '@/components/ui/button';
import { Textarea } from '@/components/ui/textarea';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { Select, SelectContent, SelectGroup, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { format } from 'date-fns';

// Interfaces para tipagem dos dados recebidos do controller
interface UserForSelect {
    id: number;
    name: string;
}

interface BlacklistedUser {
    id: number;
    name: string;
    reason: string;
    created_at: string;
    added_by: {
        name: string;
    } | null;
}

// Define as props que o componente espera receber
defineProps<{
    usersForSelect: UserForSelect[];
    blacklistedUsers: BlacklistedUser[];
}>();

// Configura o formulário com o useForm do Inertia
const form = useForm({
    user_id: null as number | null,
    reason: '',
});

// Função para enviar o formulário
const submit = () => {
    form.post(route('interno.blacklist.store'), {
        onSuccess: () => form.reset(), // Limpa o formulário após o sucesso
    });
};
</script>

<template>
    <Head title="Blacklist" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-6 p-4">
            <!-- Card com o formulário para adicionar à Blacklist -->
            <Card class="w-full max-w-3xl mx-auto">
                <CardHeader>
                    <CardTitle>Adicionar Membro à Blacklist</CardTitle>
                    <CardDescription>Selecione um membro da lista e descreva o motivo.</CardDescription>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-4">
                        <!-- Menu suspenso para selecionar o membro -->
                        <div class="space-y-2">
                            <Label for="user_id">Membro</Label>
                            <Select v-model="form.user_id">
                                <SelectTrigger>
                                    <SelectValue placeholder="Selecione um membro..." />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectGroup>
                                        <SelectItem v-for="user in usersForSelect" :key="user.id" :value="user.id">
                                            {{ user.name }}
                                        </SelectItem>
                                    </SelectGroup>
                                </SelectContent>
                            </Select>
                            <p v-if="form.errors.user_id" class="text-sm text-red-500">{{ form.errors.user_id }}</p>
                        </div>

                        <!-- Campo de texto para o motivo -->
                        <div class="space-y-2">
                            <Label for="reason">Motivo</Label>
                            <Textarea id="reason" v-model="form.reason" placeholder="Descreva detalhadamente o motivo..." />
                            <p v-if="form.errors.reason" class="text-sm text-red-500">{{ form.errors.reason }}</p>
                        </div>

                        <!-- Botão de envio -->
                        <Button type="submit" :disabled="form.processing">
                            {{ form.processing ? 'Adicionando...' : 'Adicionar à Blacklist' }}
                        </Button>
                    </form>
                </CardContent>
            </Card>

            <!-- Tabela com a lista de membros na Blacklist -->
            <div class="rounded-lg border">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Nome</TableHead>
                            <TableHead>Motivo</TableHead>
                            <TableHead>Adicionado Por</TableHead>
                            <TableHead>Data</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="user in blacklistedUsers" :key="user.id">
                            <TableCell class="font-medium">{{ user.name }}</TableCell>
                            <TableCell class="max-w-md truncate" :title="user.reason">{{ user.reason }}</TableCell>
                            <TableCell>{{ user.added_by?.name ?? 'Sistema' }}</TableCell>
                            <TableCell>{{ format(new Date(user.created_at), 'dd/MM/yyyy') }}</TableCell>
                        </TableRow>
                        <TableRow v-if="blacklistedUsers.length === 0">
                            <TableCell :colspan="4" class="h-24 text-center">A blacklist está limpa.</TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </div>
    </AppLayout>
</template>
