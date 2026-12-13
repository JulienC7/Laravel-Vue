<template>
    <AppLayout title="Modifier la clé API">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Modifier « {{ apiKey.name }} »
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="bg-white p-6 shadow-xl sm:rounded-lg">
                    <ApiKeyForm :form="form" submit-label="Enregistrer" @submit="submit" />
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script>
    import { useForm } from '@inertiajs/vue3';
    import AppLayout from '@/Layouts/AppLayout.vue';
    import ApiKeyForm from '@/Pages/ApiKeys/Partials/ApiKeyForm.vue';

    export default {
        name: 'Edit',
        components: {
            AppLayout,
            ApiKeyForm,
        },
        props: {
            apiKey: {
                type: Object,
                required: true,
            },
        },
        data() {
            return {
                form: useForm({
                    name: this.apiKey.name,
                }),
            };
        },
        methods: {
            submit() {
                this.form.put(route('api-keys.update', this.apiKey.uuid));
            },
        },
    }
</script>
