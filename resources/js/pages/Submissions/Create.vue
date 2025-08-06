<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectGroup, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Button } from '@/components/ui/button';
import { Progress } from '@/components/ui/progress';
import { ref, computed } from 'vue';
import { Target } from 'lucide-vue-next';

// Interfaces para os dados recebidos do controller
interface ActionType {
    id: number;
    name: string;
}
interface DailyProgress {
    approved: number;
    required: number;
    status: 'Batida' | 'Pendente' | 'Ausente';
}

const props = defineProps<{
    actionTypes: ActionType[];
    dailyProgress: DailyProgress;
}>();

const form = useForm({
    action_type_id: null as number | null,
    screenshot: null as File | null,
});

// --- Lógica para o Input de Arquivo Estilizado ---
const fileInput = ref<HTMLInputElement | null>(null);
const photoPreview = ref<string | null>(null);

const selectNewPhoto = () => {
    fileInput.value?.click();
};

const updatePhotoPreview = () => {
    const photo = fileInput.value?.files?.[0];
    if (!photo) return;
    form.screenshot = photo;
    const reader = new FileReader();
    reader.onload = (e) => {
        photoPreview.value = e.target?.result as string;
    };
    reader.readAsDataURL(photo);
};

// --- Lógica para o Card de Progresso ---
const progressPercentage = computed(() => {
    if (!props.dailyProgress.required) return 0;
    return (props.dailyProgress.approved / props.dailyProgress.required) * 100;
});

const statusClass = (status: string) => {
    switch (status) {
        case 'Batida': return 'text-green-500';
        case 'Ausente': return 'text-yellow-500';
        default: return 'text-blue-500'; // Pendente
    }
};

const submit = () => {
    form.post(route('submissions.store'), {
        onSuccess: () => {
            // Limpa apenas o campo de screenshot, mantendo o tipo de ação selecionado
            form.reset('screenshot');
            photoPreview.value = null;
            if(fileInput.value) {
                fileInput.value.value = '';
            }
        },
        formData: true
    });
};
</script>

<template>
    <Head title="Enviar Ação" />

    <AppLayout>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 p-4 md:p-6">

            <!-- Coluna Esquerda: Formulário de Envio -->
            <div class="lg:col-span-2">
                <Card class="w-full">
                    <CardHeader>
                        <CardTitle>Enviar Nova Ação</CardTitle>
                        <CardDescription>Selecione o tipo da ação e envie o print como prova.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <form @submit.prevent="submit" class="space-y-6">
                            <!-- Seletor de Tipo de Ação -->
                            <div class="space-y-2">
                                <Label for="action_type">Tipo da Ação</Label>
                                <Select v-model="form.action_type_id">
                                    <SelectTrigger><SelectValue placeholder="Selecione um tipo de ação..." /></SelectTrigger>
                                    <SelectContent><SelectGroup>
                                        <SelectItem v-for="action in actionTypes" :key="action.id" :value="action.id">
                                            {{ action.name }}
                                        </SelectItem>
                                    </SelectGroup></SelectContent>
                                </Select>
                                <p v-if="form.errors.action_type_id" class="text-sm text-red-500">{{ form.errors.action_type_id }}</p>
                            </div>

                            <!-- Input de Arquivo Estilizado -->
                            <div class="space-y-2">
                                <Label for="screenshot">Print da Ação (Screenshot)</Label>
                                <input id="screenshot" ref="fileInput" type="file" class="hidden" @change="updatePhotoPreview" />

                                <!-- Prévia da Imagem (agora clicável) -->
                                <div v-if="photoPreview" class="mt-2">
                                    <button type="button" @click.prevent="selectNewPhoto" class="focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 rounded-md">
                                        <span class="block w-48 h-auto rounded-md border p-1" :style="'background-image: url(\'' + photoPreview + '\'); background-size: cover; background-position: center center; aspect-ratio: 16/9;'" />
                                    </button>
                                </div>

                                <Button type="button" variant="secondary" @click.prevent="selectNewPhoto">
                                    {{ photoPreview ? 'Trocar Arquivo' : 'Selecionar Arquivo' }}
                                </Button>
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

            <!-- Coluna Direita: Card de Progresso do Dia -->
            <div class="lg:col-span-1">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-base font-medium">Progresso de Hoje</CardTitle>
                        <Target class="h-5 w-5 text-muted-foreground" />
                    </CardHeader>
                    <CardContent class="space-y-4 pt-4">
                        <div class="text-center">
                            <p class="text-4xl font-bold tracking-tighter">
                                {{ dailyProgress.approved }}<span class="text-2xl text-muted-foreground">/{{ dailyProgress.required }}</span>
                            </p>
                            <p class="text-xs text-muted-foreground">Prints Aprovados</p>
                        </div>
                        <Progress :model-value="progressPercentage" />
                        <div class="text-center text-lg font-semibold" :class="statusClass(dailyProgress.status)">
                            Status: {{ dailyProgress.status }}
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
