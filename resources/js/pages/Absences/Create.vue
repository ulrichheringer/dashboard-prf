<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { Label } from '@/components/ui/label'
import { Textarea } from '@/components/ui/textarea'
import { Button } from '@/components/ui/button'
import Datepicker from '@vuepic/vue-datepicker'
import '@vuepic/vue-datepicker/dist/main.css'
import { ref, watch } from 'vue'
import { format } from 'date-fns'

// Data de hoje (sem horário)
const today = new Date()
today.setHours(0, 0, 0, 0)

const form = useForm({
    start_date: format(today, 'yyyy-MM-dd'),
    end_date: format(today, 'yyyy-MM-dd'),
    reason: '',
})

// Inicializa com intervalo do hoje para hoje
const dateRange = ref<Date[]>([today, today])

// No watch, para limpar, defina o intervalo para [today, today], nunca null
watch(dateRange, (val) => {
    if (val.length === 2 && val[0] && val[1]) {
        form.start_date = format(val[0], 'yyyy-MM-dd')
        form.end_date = format(val[1], 'yyyy-MM-dd')
    } else {
        // Se algo estranho acontecer, reset pro padrão (não null)
        dateRange.value = [today, today]
    }
})

// Formatação customizada para o input do datepicker (exibe no formato dd/MM/yyyy - dd/MM/yyyy)
const formatInput = (dates: (Date | null)[]) => {
    if (!dates || dates.length === 0) return ''
    if (dates[0] && dates[1]) {
        return `${format(dates[0], 'dd/MM/yyyy')} - ${format(dates[1], 'dd/MM/yyyy')}`
    }
    if (dates[0]) {
        return format(dates[0], 'dd/MM/yyyy')
    }
    return ''
}

const submit = () => {
    form.post(route('absences.store'), {
        onSuccess: () => {
            form.reset()
            dateRange.value = [today, today]
        },
    })
}
</script>

<template>
    <Head title="Pedir Ausência" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col p-4">
            <Card class="w-full max-w-2xl mx-auto text-white shadow-lg">
                <CardHeader>
                    <CardTitle>Solicitar Ausência</CardTitle>
                    <CardDescription>
                        Preencha as datas e o motivo da sua ausência. O pedido será analisado por um superior.
                    </CardDescription>
                </CardHeader>

                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Seletor de Intervalo -->
                        <div class="space-y-2">
                            <Label for="date_range">Período de Ausência</Label>
                            <Datepicker
                                v-model="dateRange"
                                range
                                dark
                                placeholder="Selecione o período"
                                :disabled="form.processing"
                                :format="formatInput"
                                input-class="w-full rounded-lg border border-gray-700 bg-zinc-900 text-white px-4 py-2 placeholder:text-zinc-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                panel-class="bg-zinc-900 text-white rounded-lg p-4 shadow-lg"
                                day-cell-class="rounded-md hover:bg-purple-700 hover:text-white"
                                selected-day-cell-class="bg-purple-600 text-white font-semibold"
                                range-day-cell-class="bg-purple-400/40 text-white"
                                range-start-day-cell-class="bg-purple-700 text-white font-semibold rounded-l-md"
                                range-end-day-cell-class="bg-purple-700 text-white font-semibold rounded-r-md"
                            />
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
                                :disabled="form.processing"
                                class="min-h-[120px] rounded-lg text-white p-3 shadow-sm focus:outline-none"
                            />
                            <p v-if="form.errors.reason" class="text-sm text-red-500">{{ form.errors.reason }}</p>
                        </div>

                        <!-- Botão -->
                        <Button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full"
                        >
                            {{ form.processing ? 'Enviando...' : 'Enviar Pedido' }}
                        </Button>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
