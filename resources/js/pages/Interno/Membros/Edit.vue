<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import { Button } from '@/components/ui/button';
import { Select, SelectContent, SelectGroup, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';

const props = defineProps<{
    membro: {
        id: number;
        name: string;
        email: string;
        rank: string;
        role: string;
        discord_id: string | null;
    };
    ranks: string[];
    roles: string[];
}>();

// O formulário agora não tem mais os campos de senha
const form = useForm({
    name: props.membro.name,
    email: props.membro.email,
    rank: props.membro.rank,
    role: props.membro.role,
    discord_id: props.membro.discord_id ?? '',
});

const submit = () => {
    form.patch(route('interno.membros.update', props.membro.id));
};
</script>

<template>
    <Head title="Editar Membro" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col p-4">
            <Card class="w-full max-w-3xl mx-auto">
                <CardHeader>
                    <CardTitle>Editar Membro: {{ membro.name }}</CardTitle>
                    <CardDescription>Altere os dados do membro abaixo.</CardDescription>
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

                        <!-- Cargo e Permissão -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="rank">Cargo (Patente)</Label>
                                <Select v-model="form.rank">
                                    <SelectTrigger><SelectValue /></SelectTrigger>
                                    <SelectContent><SelectGroup>
                                        <SelectItem v-for="rank in ranks" :key="rank" :value="rank">{{ rank }}</SelectItem>
                                    </SelectGroup></SelectContent>
                                </Select>
                                <p v-if="form.errors.rank" class="text-sm text-red-500">{{ form.errors.rank }}</p>
                            </div>
                            <div class="space-y-2">
                                <Label for="role">Permissão (Role)</Label>
                                <Select v-model="form.role">
                                    <SelectTrigger><SelectValue /></SelectTrigger>
                                    <SelectContent><SelectGroup>
                                        <SelectItem v-for="role in roles" :key="role" :value="role">{{ role }}</SelectItem>
                                    </SelectGroup></SelectContent>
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
                            {{ form.processing ? 'Salvando...' : 'Salvar Alterações' }}
                        </Button>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
