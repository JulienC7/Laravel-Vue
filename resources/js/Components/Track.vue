<template>
    <div class="overflow-hidden rounded-md bg-gray-100">
        <img
            v-if="track.image"
            :src="`/storage/${track.image}`"
            :alt="track.title"
            class="aspect-square w-full object-cover"
        >
        <div class="flex items-center justify-between gap-2 p-4">
            <div class="min-w-0">
                <p class="truncate font-semibold text-gray-900">{{ track.title }}</p>
                <p class="truncate text-sm text-gray-500">{{ track.artist }}</p>
            </div>
            <div class="flex shrink-0 items-center gap-2">
                <Link
                    :href="route('tracks.edit', track.uuid)"
                    class="text-sm text-gray-600 hover:underline"
                >
                    Modifier
                </Link>
                <button
                    type="button"
                    class="rounded-full bg-gray-800 px-3 py-2 text-sm text-white hover:bg-gray-700"
                    @click="$emit('play', track)"
                >
                    {{ isPlaying ? 'Pause' : 'Lecture' }}
                </button>
            </div>
        </div>
    </div>
</template>

<script>
    import { Link } from '@inertiajs/vue3';

    export default {
        name: 'Track',
        components: {
            Link,
        },
        props: {
            track: {
                type: Object,
                required: true,
            },
            isPlaying: {
                type: Boolean,
                default: false,
            },
        },
        emits: ['play'],
    }
</script>
