<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { format } from 'date-fns';

interface Submission {
    id: number;
    file_path: string;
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
    submission: Submission;
}>();

const approve = () => {
    // O router.patch envia a requisição para o backend.
    router.patch(route('interno.aprovacoes.approve', props.submission.id), {}, {
        preserveScroll: true, // Mantém a posição do scroll ao voltar.
    });
};

const deny = () => {
    router.patch(route('interno.aprovacoes.deny', props.submission.id), {}, {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="`Analisar Ação #${submission.id}`" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col p-4">
            <Card class="w-full max-w-4xl mx-auto">
                <CardHeader>
                    <CardTitle>Análise de Ação #{{ submission.id }}</CardTitle>
                    <CardDescription>
                        Enviado por: {{ submission.user.name }} ({{ submission.user.rank }}) em {{ format(new Date(submission.created_at), 'dd/MM/yyyy HH:mm') }}
                    </CardDescription>
                </CardHeader>
                <CardContent class="space-y-6">
                    <div>
                        <h4 class="font-semibold mb-2">Tipo
                            da Ação:
                            {{ submission.action_type.name
                            }}</h4>
                        <div class="border rounded-lg p-2 bg-secondary/30">
                            <img :src="`/storage/${submission.file_path}`" alt="Print da ação" class="w-full h-auto rounded-md">
                        </div>
                    </div>

                    <div class="flex justify-end gap-4">
                        <Button @click="deny" variant="destructive">Negar</Button>
                        <Button @click="approve" variant="default">Aprovar</Button>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
