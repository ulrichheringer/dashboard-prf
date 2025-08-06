<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { Button } from '@/components/ui/button';
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover';
import { Calendar } from '@/components/ui/calendar';
import { Calendar as CalendarIcon } from 'lucide-vue-next';
import { ref, watch, computed } from 'vue';
import { format } from 'date-fns';
import { ptBR } from 'date-fns/locale';
import { cn } from '@/lib/utils';
import { today, getLocalTimeZone, type DateValue } from '@internationalized/date';

// --- Lógica do Formulário ---
const form = useForm({
    start_date: format(new Date(), 'yyyy-MM-dd'),
    end_date: '',
    reason: '',
});

// --- Datas reativas ---
const startDate = ref<DateValue>(today(getLocalTimeZone()));
const endDate = ref<DateValue | undefined>(undefined);

// --- Computado para range (v-model.range exige array) ---
const dateRange = computed<DateValue[]>({
    get: () => {
        if (startDate.value && endDate.value) return [startDate.value, endDate.value];
        if (startDate.value) return [startDate.value];
        return [];
    },
    set: ([start, end]) => {
        startDate.value = start;
        endDate.value = end;
    },
});

// --- Atualiza form com as datas como string ---
watch([startDate, endDate], ([start, end]) => {
    form.start_date = start ? start.toString() : '';
    form.end_date = end ? end.toString() : '';
});

// --- Formatação do texto do botão com a data ---
const formattedDateRange = computed(() => {
    if (startDate.value) {
        const start = format(startDate.value.toDate(getLocalTimeZone()), "dd 'de' LLL, y", { locale: ptBR });
        if (endDate.value) {
            const end = format(endDate.value.toDate(getLocalTimeZone()), "dd 'de' LLL, y", { locale: ptBR });
            return `${start} - ${end}`;
        }
        return start;
    }
    return "Escolha um período...";
});

// --- Envio do formulário ---
const submit = () => {
    form.post(route('absences.store'), {
        onSuccess: () => {
            form.reset();
            startDate.value = today(getLocalTimeZone());
            endDate.value = undefined;
        },
    });
};
</script>

<template>
    <Head title="Pedir Ausência" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col p-4">
            <Card class="w-full max-w-2xl mx-auto">
                <CardHeader>
                    <CardTitle>Solicitar
                        Ausência 2</CardTitle>
                    <CardDescription>
                        Preencha as datas e o motivo da sua ausência. O pedido será analisado por um superior.
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Intervalo de Datas -->
                        <div class="space-y-2">
                            <Label for="date_range">Período de Ausência</Label>
                            <Popover>
                                <PopoverTrigger as-child>
                                    <Button
                                        variant="outline"
                                        class="w-full justify-start text-left font-medium hover:bg-muted px-4 py-2 border rounded-lg shadow-sm transition-all duration-150"
                                        :class="dateRange.length === 0 && 'text-muted-foreground'"
                                    >
                                        <CalendarIcon class="mr-2 h-4 w-4 text-muted-foreground" />
                                        <span>{{ formattedDateRange }}</span>
                                    </Button>
                                </PopoverTrigger>
                                <PopoverContent class="w-auto p-0 mt-2 rounded-lg border bg-white shadow-xl">
                                    <Calendar
                                        v-model:range="dateRange"
                                        :min-value="today(getLocalTimeZone())"
                                        :columns="2"
                                        class="rounded-lg p-4"
                                    />
                                </PopoverContent>
                            </Popover>
                            <p v-if="form.errors.start_date" class="text-sm text-red-500">{{ form.errors.start_date }}</p>
                            <p v-if="form.errors.end_date" class="text-sm text-red-500">{{ form.errors.end_date }}</p>
                        </div>

                        <!-- Campo Motivo -->
                        <div class="space-y-2">
                            <Label for="reason">Motivo</Label>
                            <Textarea
                                id="reason"
                                v-model="form.reason"
                                placeholder="Seja breve e claro..."
                                class="min-h-[120px] rounded-lg border p-3 shadow-sm"
                            />
                            <p v-if="form.errors.reason" class="text-sm text-red-500">{{ form.errors.reason }}</p>
                        </div>

                        <!-- Botão -->
                        <Button type="submit" :disabled="form.processing" class="w-full mt-4">
                            {{ form.processing ? 'Enviando...' : 'Enviar Pedido' }}
                        </Button>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
