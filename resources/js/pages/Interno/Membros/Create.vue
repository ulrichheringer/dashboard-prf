<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import { Button } from '@/components/ui/button';
import { Select, SelectContent, SelectGroup, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';

defineProps<{
    ranks: string[];
    roles: string[];
}>();

// A CORREÇÃO ESTÁ AQUI
const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    rank: '',
    role: 'Membro', // Define 'Membro' como o valor padrão
    discord_id: '',
});

const submit = () => {
    form.post(route('interno.membros.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <!-- O SEU TEMPLATE CONTINUA EXATAMENTE O MESMO, NENHUMA MUDANÇA É NECESSÁRIA AQUI -->
    <Head title="Cadastrar Novo Membro" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col p-4">
            <Card class="w-full max-w-3xl mx-auto">
                <CardHeader>
                    <CardTitle>Cadastrar Novo Membro</CardTitle>
                    <CardDescription>Preencha os dados abaixo para registrar um novo membro na corporação.</CardDescription>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Nome e E-mail -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="name">Nome Completo</Label>
                                <Input id="name" type="text" v-model="form.name" />
                                <p v-if="form.errors.name" class="text-sm text-red-500">{{ form.errors.name }}</p>
                            </div>
                            <div class="space-y-2">
                                <Label for="email">E-mail</Label>
                                <Input id="email" type="email" v-model="form.email" />
                                <p v-if="form.errors.email" class="text-sm text-red-500">{{ form.errors.email }}</p>
                            </div>
                        </div>
                        <!-- Senha -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="password">Senha</Label>
                                <Input id="password" type="password" v-model="form.password" />
                                <p v-if="form.errors.password" class="text-sm text-red-500">{{ form.errors.password }}</p>
                            </div>
                            <div class="space-y-2">
                                <Label for="password_confirmation">Confirmar Senha</Label>
                                <Input id="password_confirmation" type="password" v-model="form.password_confirmation" />
                            </div>
                        </div>
                        <!-- Cargo e Permissão -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="rank">Cargo (Patente)</Label>
                                <Select v-model="form.rank">
                                    <SelectTrigger><SelectValue placeholder="Selecione um cargo..." /></SelectTrigger>
                                    <SelectContent>
                                        <SelectGroup>
                                            <SelectItem v-for="rank in ranks" :key="rank" :value="rank">{{ rank }}</SelectItem>
                                        </SelectGroup>
                                    </SelectContent>
                                </Select>
                                <p v-if="form.errors.rank" class="text-sm text-red-500">{{ form.errors.rank }}</p>
                            </div>
                            <div class="space-y-2">
                                <Label for="role">Permissão (Role)</Label>
                                <Select v-model="form.role">
                                    <SelectTrigger><SelectValue placeholder="Selecione uma permissão..." /></SelectTrigger>
                                    <SelectContent>
                                        <SelectGroup>
                                            <SelectItem v-for="role in roles" :key="role" :value="role">{{ role }}</SelectItem>
                                        </SelectGroup>
                                    </SelectContent>
                                </Select>
                                <p v-if="form.errors.role" class="text-sm text-red-500">{{ form.errors.role }}</p>
                            </div>
                        </div>
                        <!-- ID Discord -->
                        <div class="space-y-2">
                            <Label for="discord_id">ID do Discord (Opcional)</Label>
                            <Input id="discord_id" type="text" v-model="form.discord_id" />
                            <p v-if="form.errors.discord_id" class="text-sm text-red-500">{{ form.errors.discord_id }}</p>
                        </div>
                        <!-- Botão -->
                        <Button type="submit" :disabled="form.processing">
                            {{ form.processing ? 'Cadastrando...' : 'Cadastrar Membro' }}
                        </Button>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
