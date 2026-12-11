<template>
    <MusicLayout>
        <template #title>
            Ajouter une musique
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

                <div class="mb-5">
                    <label for="image" class="mb-2 block text-sm font-medium text-gray-900">Image</label>
                    <input
                        id="image"
                        type="file"
                        accept="image/*"
                        class="block w-full cursor-pointer rounded-lg border border-gray-300 bg-gray-50 text-sm text-gray-900 focus:outline-none"
                        :class="{ 'border-red-500': form.errors.image }"
                        @input="form.image = $event.target.files[0]"
                    >
                    <p class="mt-1 text-sm text-gray-500">PNG, JPG, GIF… (5 Mo max, facultatif)</p>
                    <p v-if="form.errors.image" class="mt-2 text-sm text-red-600">{{ form.errors.image }}</p>
                </div>

                <div class="mb-5">
                    <label for="music" class="mb-2 block text-sm font-medium text-gray-900">Son</label>
                    <input
                        id="music"
                        type="file"
                        accept=".mp3,.wav,.ogg,audio/*"
                        class="block w-full cursor-pointer rounded-lg border border-gray-300 bg-gray-50 text-sm text-gray-900 focus:outline-none"
                        :class="{ 'border-red-500': form.errors.music }"
                        @input="form.music = $event.target.files[0]"
                    >
                    <p class="mt-1 text-sm text-gray-500">MP3, WAV ou OGG (20 Mo max)</p>
                    <p v-if="form.errors.music" class="mt-2 text-sm text-red-600">{{ form.errors.music }}</p>
                </div>

                <progress
                    v-if="form.progress"
                    :value="form.progress.percentage"
                    max="100"
                    class="mb-5 w-full"
                >
                    {{ form.progress.percentage }}%
                </progress>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-blue-700 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 disabled:opacity-50 sm:w-auto"
                    :disabled="form.processing"
                >
                    Ajouter
                </button>
            </form>
        </template>
    </MusicLayout>
</template>

<script>
    import { useForm } from '@inertiajs/vue3';
    import MusicLayout from '@/Layouts/MusicLayout.vue';

    const MAX_IMAGE_SIZE = 5 * 1024 * 1024;
    const MAX_MUSIC_SIZE = 20 * 1024 * 1024;
    const MUSIC_EXTENSIONS = ['mp3', 'wav', 'ogg'];

    export default {
        name: 'Create',
        components: {
            MusicLayout,
        },
        data() {
            return {
                form: useForm({
                    title: '',
                    artist: '',
                    image: null,
                    music: null,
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

                if (this.form.image) {
                    if (!this.form.image.type.startsWith('image/')) {
                        this.form.setError('image', 'Le fichier doit être une image.');
                    } else if (this.form.image.size > MAX_IMAGE_SIZE) {
                        this.form.setError('image', "L'image ne doit pas dépasser 5 Mo.");
                    }
                }

                if (!this.form.music) {
                    this.form.setError('music', 'Le son est obligatoire.');
                } else {
                    const extension = this.form.music.name.split('.').pop().toLowerCase();

                    if (!MUSIC_EXTENSIONS.includes(extension)) {
                        this.form.setError('music', 'Le son doit être un fichier MP3, WAV ou OGG.');
                    } else if (this.form.music.size > MAX_MUSIC_SIZE) {
                        this.form.setError('music', 'Le son ne doit pas dépasser 20 Mo.');
                    }
                }

                return !this.form.hasErrors;
            },
            submit() {
                if (!this.validate()) {
                    return;
                }

                this.form.post(route('tracks.store'));
            },
        },
    }
</script>
