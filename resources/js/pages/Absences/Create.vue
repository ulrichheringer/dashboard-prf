<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import { Button } from '@/components/ui/button';

// 👇 1. Pega a data de hoje no formato YYYY-MM-DD
const today = new Date().toISOString().split('T')[0];

const form = useForm({
    start_date: '',
    end_date: '',
    reason: '',
});

const submit = () => {
    form.post(route('absences.store'));
};
</script>

<template>
    <Head title="Pedir Ausência" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col p-4">
            <Card class="w-full max-w-2xl mx-auto">
                <CardHeader>
                    <CardTitle>Solicitar Ausência</CardTitle>
                    <CardDescription>Preencha as datas e o motivo da sua ausência. O pedido será analisado por um superior.</CardDescription>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="start_date">Data de Início</Label>
                                <Input id="start_date" type="date" v-model="form.start_date" :min="today" />
                                <p v-if="form.errors.start_date" class="text-sm text-red-500">{{ form.errors.start_date }}</p>
                            </div>
                            <div class="space-y-2">
                                <Label for="end_date">Data de Fim</Label>
                                <Input id="end_date" type="date" v-model="form.end_date" :min="form.start_date || today" />
                                <p v-if="form.errors.end_date" class="text-sm text-red-500">{{ form.errors.end_date }}</p>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <Label for="reason">Motivo</Label>
                            <Textarea id="reason" v-model="form.reason" placeholder="Seja breve e claro..." />
                            <p v-if="form.errors.reason" class="text-sm text-red-500">{{ form.errors.reason }}</p>
                        </div>
                        <Button type="submit" :disabled="form.processing">
                            {{ form.processing ? 'Enviando...' : 'Enviar Pedido' }}
                        </Button>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
