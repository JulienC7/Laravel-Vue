<template>
    <MusicLayout>
        <template #title>
            Modifier « {{ track.title }} »
        </template>

        <template #content>
            <form class="max-w-xl" @submit.prevent="submit">
                <div class="mb-5">
                    <label for="title" class="mb-2 block text-sm font-medium text-gray-900">Titre</label>
                    <input
                        id="title"
                        v-model="form.title"
                        type="text"
                        class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                        :class="{ 'border-red-500 bg-red-50': form.errors.title }"
                        placeholder="Titre de la musique"
                    >
                    <p v-if="form.errors.title" class="mt-2 text-sm text-red-600">{{ form.errors.title }}</p>
                </div>

                <div class="mb-5">
                    <label for="artist" class="mb-2 block text-sm font-medium text-gray-900">Artiste</label>
                    <input
                        id="artist"
                        v-model="form.artist"
                        type="text"
                        class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                        :class="{ 'border-red-500 bg-red-50': form.errors.artist }"
                        placeholder="Nom de l'artiste"
                    >
                    <p v-if="form.errors.artist" class="mt-2 text-sm text-red-600">{{ form.errors.artist }}</p>
                </div>

                <div class="flex items-center gap-4">
                    <button
                        type="submit"
                        class="rounded-lg bg-blue-700 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 disabled:opacity-50"
                        :disabled="form.processing"
                    >
                        Enregistrer
                    </button>
                    <Link :href="route('tracks.index')" class="text-sm text-gray-600 hover:underline">
                        Annuler
                    </Link>
                </div>
            </form>
        </template>
    </MusicLayout>
</template>

<script>
    import { Link, useForm } from '@inertiajs/vue3';
    import MusicLayout from '@/Layouts/MusicLayout.vue';

    export default {
        name: 'Edit',
        components: {
            Link,
            MusicLayout,
        },
        props: {
            track: {
                type: Object,
                required: true,
            },
        },
        data() {
            return {
                form: useForm({
                    title: this.track.title,
                    artist: this.track.artist,
                }),
            };
        },
        methods: {
            validate() {
                this.form.clearErrors();

                if (!this.form.title.trim()) {
                    this.form.setError('title', 'Le titre est obligatoire.');
                }

                if (!this.form.artist.trim()) {
                    this.form.setError('artist', "L'artiste est obligatoire.");
                }

                return !this.form.hasErrors;
            },
            submit() {
                if (!this.validate()) {
                    return;
                }

                this.form.put(route('tracks.update', this.track.uuid));
            },
        },
    }
</script>
