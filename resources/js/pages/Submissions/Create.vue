<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectGroup, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Input } from '@/components/ui/input';
import { Button } from '@/components/ui/button';
import { Progress } from '@/components/ui/progress';

interface ActionType {
    id: number;
    name: string;
}

interface Props {
    actionTypes: ActionType[];
}

const props = defineProps<Props>();

// O useForm do Inertia gerencia o estado do formulário, erros e progresso de upload.
const form = useForm({
    action_type_id: null,
    screenshot: null as File | null,
});

const submit = () => {
    form.post(route('submissions.store'), {
        onSuccess: () => form.reset(), // Limpa o formulário após o sucesso.
    });
};
</script>

<template>
    <Head title="Enviar Ação" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col p-4">
            <Card class="w-full max-w-2xl mx-auto">
                <CardHeader>
                    <CardTitle>Enviar Nova Ação</CardTitle>
                    <CardDescription>Selecione o tipo da ação e envie o print como prova.</CardDescription>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="space-y-2">
                            <Label for="action_type">Tipo da Ação</Label>
                            <Select v-model="form.action_type_id">
                                <SelectTrigger>
                                    <SelectValue placeholder="Selecione um tipo de ação..." />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectGroup>
                                        <SelectItem v-for="action in actionTypes" :key="action.id" :value="String(action.id)">
                                            {{ action.name }}
                                        </SelectItem>
                                    </SelectGroup>
                                </SelectContent>
                            </Select>
                            <p v-if="form.errors.action_type_id" class="text-sm text-red-500">{{ form.errors.action_type_id }}</p>
                        </div>

                        <div class="space-y-2">
                            <Label for="screenshot">Print da Ação (Screenshot)</Label>
                            <Input
                                id="screenshot"
                                type="file"
                                @input="form.screenshot = ($event.target as HTMLInputElement).files?.[0] ?? null"
                                class="file:text-foreground"
                            />
                            <p v-if="form.errors.screenshot" class="text-sm text-red-500">{{ form.errors.screenshot }}</p>
                        </div>

                        <div v-if="form.progress" class="space-y-2">
                            <Label>Progresso do Upload</Label>
                            <Progress :model-value="form.progress.percentage" />
                        </div>

                        <Button type="submit" :disabled="form.processing">
                            {{ form.processing ? 'Enviando...' : 'Enviar Ação' }}
                        </Button>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
