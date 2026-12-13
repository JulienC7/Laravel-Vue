<template>
    <AppLayout title="Clés API">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Clés API
                </h2>
                <Link
                    :href="route('api-keys.create')"
                    class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800"
                >
                    Nouvelle clé
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg">
                    <p v-if="apiKeys.length === 0" class="p-6 text-gray-500">
                        Vous n'avez pas encore de clé API.
                    </p>

                    <table v-else class="w-full text-left text-sm text-gray-700">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-6 py-3">Nom</th>
                                <th class="px-6 py-3">Clé</th>
                                <th class="px-6 py-3">Créée le</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="apiKey in apiKeys"
                                :key="apiKey.uuid"
                                class="border-t border-gray-100"
                            >
                                <td class="px-6 py-4 font-medium text-gray-900">{{ apiKey.name }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <code class="max-w-xs truncate rounded bg-gray-100 px-2 py-1 text-xs">{{ apiKey.key }}</code>
                                        <button
                                            type="button"
                                            class="text-xs text-blue-700 hover:underline"
                                            @click="copy(apiKey)"
                                        >
                                            {{ copiedUuid === apiKey.uuid ? 'Copiée !' : 'Copier' }}
                                        </button>
                                    </div>
                                </td>
                                <td class="px-6 py-4">{{ formatDate(apiKey.created_at) }}</td>
                                <td class="px-6 py-4 text-right">
                                    <Link
                                        :href="route('api-keys.edit', apiKey.uuid)"
                                        class="me-4 text-blue-700 hover:underline"
                                    >
                                        Modifier
                                    </Link>
                                    <button
                                        type="button"
                                        class="text-red-600 hover:underline"
                                        @click="destroy(apiKey)"
                                    >
                                        Supprimer
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script>
    import { Link, router } from '@inertiajs/vue3';
    import AppLayout from '@/Layouts/AppLayout.vue';

    export default {
        name: 'Index',
        components: {
            AppLayout,
            Link,
        },
        props: {
            apiKeys: {
                type: Array,
                required: true,
            },
        },
        data() {
            return {
                copiedUuid: null,
            };
        },
        methods: {
            formatDate(date) {
                return new Date(date).toLocaleDateString('fr-FR');
            },
            async copy(apiKey) {
                await navigator.clipboard.writeText(apiKey.key);
                this.copiedUuid = apiKey.uuid;
            },
            destroy(apiKey) {
                if (!confirm(`Supprimer la clé « ${apiKey.name} » ? Les applications qui l'utilisent n'auront plus accès à l'API.`)) {
                    return;
                }

                router.delete(route('api-keys.destroy', apiKey.uuid));
            },
        },
    }
</script>
