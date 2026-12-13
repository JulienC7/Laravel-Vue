<template>
    <AppLayout title="Nouvelle clé API">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Nouvelle clé API
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="bg-white p-6 shadow-xl sm:rounded-lg">
                    <ApiKeyForm :form="form" submit-label="Créer" @submit="submit" />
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
        name: 'Create',
        components: {
            AppLayout,
            ApiKeyForm,
        },
        data() {
            return {
                form: useForm({
                    name: '',
                }),
            };
        },
        methods: {
            submit() {
                this.form.post(route('api-keys.store'));
            },
        },
    }
</script>
