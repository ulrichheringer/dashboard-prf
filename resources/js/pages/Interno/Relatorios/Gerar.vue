<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { Textarea } from '@/components/ui/textarea';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectGroup, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { ref, watch, computed } from 'vue';
import { startOfWeek, subWeeks, format } from 'date-fns';

const props = defineProps<{
    relatorioTexto: string;
    selectedDate: string | null; // Recebe a data do controller
}>();

// 'ref' para o v-model do seletor de data. O valor será uma string 'YYYY-MM-DD'.
const dateForPicker = ref(props.selectedDate);
const copyStatus = ref('Copiar Relatório');

// Propriedade computada que gera a lista de semanas disponíveis.
const availableWeeks = computed(() => {
    const weeks = [];
    const today = new Date();
    // Garante que estamos pegando a segunda-feira da semana atual.
    const startOfThisWeek = startOfWeek(today, { weekStartsOn: 1 });

    // Gera uma lista com as últimas 20 semanas (incluindo a atual).
    for (let i = 0; i < 20; i++) {
        const weekStart = subWeeks(startOfThisWeek, i);
        weeks.push({
            value: format(weekStart, 'yyyy-MM-dd'), // Formato para o backend
            text: `Semana de ${format(weekStart, 'dd/MM/yyyy')}` // Formato para exibição
        });
    }
    return weeks;
});

// 'watch' observa mudanças na data selecionada no menu suspenso.
watch(dateForPicker, (newDate) => {
    if (newDate) {
        // Quando a data muda, faz uma nova visita à mesma página,
        // passando a nova data como um parâmetro de query.
        router.get(route('interno.relatorios.semanal'), { date: newDate }, {
            preserveState: true,
            replace: true,
        });
    }
});

const copyToClipboard = () => {
    navigator.clipboard.writeText(props.relatorioTexto).then(() => {
        copyStatus.value = 'Copiado!';
        setTimeout(() => {
            copyStatus.value = 'Copiar Relatório';
        }, 2000);
    }).catch(err => {
        copyStatus.value = 'Erro ao copiar!';
        console.error('Erro ao copiar texto: ', err);
    });
};
</script>

<template>
    <Head title="Gerar Relatório Semanal" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 bg-background/80 dark:bg-background/90">
            <div class="rounded-lg border p-4">
                <div class="flex flex-wrap justify-between items-center gap-4 mb-4">
                    <div>
                        <h3 class="text-lg font-medium">Relatório Semanal Formatado</h3>
                        <p class="text-sm text-muted-foreground">
                            Selecione a semana para gerar o relatório correspondente.
                        </p>
                    </div>

                    <!-- Seletor de Data (agora um menu suspenso) -->
                    <div class="flex items-center gap-2">
                        <Label for="week-picker">Selecionar Semana:</Label>
                        <Select v-model="dateForPicker">
                            <SelectTrigger class="w-[240px]">
                                <SelectValue placeholder="Escolha uma semana..." />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectGroup>
                                    <SelectItem v-for="week in availableWeeks" :key="week.value" :value="week.value">
                                        {{ week.text }}
                                    </SelectItem>
                                </SelectGroup>
                            </SelectContent>
                        </Select>
                    </div>
                </div>

                <Textarea
                    :model-value="relatorioTexto"
                    readonly
                    class="h-[60vh] font-mono text-sm whitespace-pre-wrap"
                />

                <div class="mt-4 flex justify-end">
                    <Button @click="copyToClipboard">{{ copyStatus }}</Button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
