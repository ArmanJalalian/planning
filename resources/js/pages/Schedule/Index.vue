<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { MapPin, Users } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { index as scheduleRoute } from '@/routes/schedule';

interface PlannedEmployee {
    id: string;
    gender: string;
    height: number | null;
    experience: number | null;
    drivers_license_type: string | null;
}

interface TicketSchedule {
    id: string;
    location_id: string;
    amount_requested: number;
    bearers_shoulder: boolean;
    gender_preference: string | null;
    datetime_start: string;
    datetime_end: string;
    is_plannable: boolean;
    planned_employees: PlannedEmployee[] | null;
}

defineProps<{
    schedule: TicketSchedule[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Schedule',
                href: scheduleRoute.url(),
            },
        ],
    },
});

function formatDate(iso: string): string {
    return new Date(iso).toLocaleDateString([], { weekday: 'short', month: 'short', day: 'numeric' });
}

function formatTime(iso: string): string {
    return new Date(iso).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
}

function sortedEmployees(ticket: TicketSchedule): PlannedEmployee[] {
    const employees = ticket.planned_employees ?? [];

    if (!ticket.bearers_shoulder) {
        return employees;
    }

    return [...employees].sort((a, b) => (b.height ?? 0) - (a.height ?? 0));
}
</script>

<template>
    <Head title="Schedule" />

    <div class="flex flex-col gap-6 p-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Schedule</h1>
            <p class="text-sm text-muted-foreground">
                {{ schedule.length }} ticket{{ schedule.length !== 1 ? 's' : '' }}
            </p>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <Card v-for="ticket in schedule" :key="ticket.id">
                <CardHeader class="pb-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-medium tracking-wide text-muted-foreground uppercase">
                                {{ formatDate(ticket.datetime_start) }}
                            </span>
                            <CardTitle class="text-base">
                                {{ formatTime(ticket.datetime_start) }} – {{ formatTime(ticket.datetime_end) }}
                            </CardTitle>
                        </div>
                        <Badge :variant="ticket.is_plannable ? 'default' : 'destructive'">
                            {{ ticket.is_plannable ? 'Planned' : 'Cannot plan' }}
                        </Badge>
                    </div>

                    <div class="flex flex-wrap gap-1.5 pt-1">
                        <Badge variant="secondary" class="gap-1">
                            <MapPin class="size-3" />
                            {{ ticket.location_id.slice(-6) }}
                        </Badge>
                        <Badge variant="secondary" class="gap-1">
                            <Users class="size-3" />
                            {{ ticket.amount_requested }} needed
                        </Badge>
                        <Badge v-if="ticket.bearers_shoulder" variant="outline">Bearers</Badge>
                        <Badge v-if="ticket.gender_preference" variant="outline" class="capitalize">
                            {{ ticket.gender_preference }} only
                        </Badge>
                    </div>
                </CardHeader>

                <CardContent>
                    <div
                        v-if="ticket.is_plannable && ticket.planned_employees?.length"
                        class="space-y-1"
                    >
                        <div
                            v-for="(employee, index) in sortedEmployees(ticket)"
                            :key="employee.id"
                            class="flex items-center justify-between rounded-md px-2 py-1.5 text-sm odd:bg-muted/40"
                        >
                            <div class="flex items-center gap-2">
                                <span class="w-4 text-xs tabular-nums text-muted-foreground">
                                    {{ index + 1 }}
                                </span>
                                <Badge variant="outline" class="capitalize text-xs">
                                    {{ employee.gender }}
                                </Badge>
                                <span
                                    v-if="employee.drivers_license_type"
                                    class="text-xs text-muted-foreground"
                                >
                                    {{ employee.drivers_license_type }}
                                </span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span v-if="employee.height" class="text-xs tabular-nums text-muted-foreground">
                                    {{ employee.height }} cm
                                </span>
                                <span class="text-xs tabular-nums text-muted-foreground">
                                    {{ employee.experience ?? 0 }} days exp.
                                </span>
                            </div>
                        </div>
                    </div>

                    <p v-else class="text-sm text-muted-foreground">
                        Not enough eligible employees available for this ticket.
                    </p>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
