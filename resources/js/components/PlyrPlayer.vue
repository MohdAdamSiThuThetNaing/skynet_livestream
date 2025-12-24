<template>
    <div id="player" :data-plyr-provider="this.video.video_type" :data-plyr-embed-id="this.video.video_id"></div>
</template>

<script>

import Plyr from "plyr";
import 'plyr/dist/plyr.css';

export default {
    name: "PlyrPlayer",
    props: {
        video: {
            type: Object,
            required: true,
        }
    },
    data() {
        return {
            player: null
        }
    },
    mounted() {
        this.videoPlayer();
    },

    methods: {
        videoPlayer() {
            try {
                this.player = new Plyr('#player');
            } catch (e) {

            }
        },
    },

    beforeDestroy() {
        if (this.player) {
            this.player.dispose()
        }
    }
}
</script>
