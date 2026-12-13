<template>
    <form class="max-w-xl" @submit.prevent="submit">
        <div class="mb-5">
            <label for="name" class="mb-2 block text-sm font-medium text-gray-900">Nom</label>
            <input
                id="name"
                v-model="form.name"
                type="text"
                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                :class="{ 'border-red-500 bg-red-50': form.errors.name }"
                placeholder="Ex : Application mobile"
                autofocus
            >
            <p v-if="form.errors.name" class="mt-2 text-sm text-red-600">{{ form.errors.name }}</p>
        </div>

        <div class="flex items-center gap-4">
            <button
                type="submit"
                class="rounded-lg bg-blue-700 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 disabled:opacity-50"
                :disabled="form.processing"
            >
                {{ submitLabel }}
            </button>
            <Link :href="route('api-keys.index')" class="text-sm text-gray-600 hover:underline">
                Annuler
            </Link>
        </div>
    </form>
</template>

<script>
    import { Link } from '@inertiajs/vue3';

    export default {
        name: 'ApiKeyForm',
        components: {
            Link,
        },
        props: {
            form: {
                type: Object,
                required: true,
            },
            submitLabel: {
                type: String,
                required: true,
            },
        },
        emits: ['submit'],
        methods: {
            submit() {
                this.form.clearErrors();

                if (!this.form.name.trim()) {
                    this.form.setError('name', 'Le nom est obligatoire.');

                    return;
                }

                this.$emit('submit');
            },
        },
    }
</script>
