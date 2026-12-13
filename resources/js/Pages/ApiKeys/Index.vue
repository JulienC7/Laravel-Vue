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
                <div
                    v-if="plainKey"
                    class="mb-6 rounded-lg border border-green-300 bg-green-50 p-4 text-sm text-green-800"
                >
                    <p class="font-semibold">Votre nouvelle clé API :</p>
                    <div class="mt-2 flex items-center gap-3">
                        <code class="break-all rounded bg-white px-2 py-1 text-xs text-gray-900">{{ plainKey }}</code>
                        <button
                            type="button"
                            class="shrink-0 rounded-lg bg-green-700 px-3 py-1.5 text-xs font-medium text-white hover:bg-green-800"
                            @click="copy"
                        >
                            {{ copied ? 'Copiée !' : 'Copier' }}
                        </button>
                    </div>
                    <p class="mt-2">
                        Copiez-la maintenant : pour votre sécurité, elle ne sera plus jamais affichée.
                    </p>
                </div>

                <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg">
                    <p v-if="apiKeys.length === 0" class="p-6 text-gray-500">
                        Vous n'avez pas encore de clé API.
                    </p>

                    <table v-else class="w-full text-left text-sm text-gray-700">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-6 py-3">Nom</th>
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
                copied: false,
            };
        },
        computed: {
            plainKey() {
                return this.$page.props.flash.plainKey;
            },
        },
        methods: {
            formatDate(date) {
                return new Date(date).toLocaleDateString('fr-FR');
            },
            async copy() {
                await navigator.clipboard.writeText(this.plainKey);
                this.copied = true;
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
