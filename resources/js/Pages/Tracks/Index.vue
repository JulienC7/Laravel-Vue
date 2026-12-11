<template>
    <MusicLayout>
        <template #title>
            Mes musiques
        </template>

        <template #action>
            <Link
                :href="route('tracks.create')"
                class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700"
            >
                Ajouter
            </Link>
        </template>

        <template #content>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <Track
                    v-for="track in tracks"
                    :key="track.uuid"
                    :track="track"
                    :is-playing="currentTrack?.uuid === track.uuid && isPlaying"
                    @play="play"
                />
            </div>
        </template>
    </MusicLayout>
</template>

<script>
    import { Link } from '@inertiajs/vue3';
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import Track from '@/Components/Track.vue';

    export default {
        name: 'Index',
        props: {
            tracks: Array,
        },
        components: {
            Link,
            MusicLayout,
            Track,
        },
        data() {
            return {
                audio: null,
                currentTrack: null,
                isPlaying: false,
            };
        },
        methods: {
            play(track) {
                if (this.currentTrack?.uuid === track.uuid) {
                    if (this.audio.paused) {
                        this.audio.play();
                        this.isPlaying = true;
                    } else {
                        this.audio.pause();
                        this.isPlaying = false;
                    }

                    return;
                }

                this.audio?.pause();

                this.audio = new Audio(`/storage/${track.music}`);
                this.audio.addEventListener('ended', () => {
                    this.isPlaying = false;
                });
                this.audio.play();

                this.currentTrack = track;
                this.isPlaying = true;
            },
        },
        unmounted() {
            this.audio?.pause();
        },
    }
</script>
