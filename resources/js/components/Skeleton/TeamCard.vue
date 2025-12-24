<script type="text/ecmascript-6">

import { Skeleton, SkeletonTheme } from 'vue-loading-skeleton';

export default {
    components: { Skeleton, SkeletonTheme },

    props: {
        loading: Boolean
    },
}
</script>

<template>
    <SkeletonTheme color="#e6f3fd" highlight="#eef6fd" :loading="true">
        <div class="sn-card team-card">
            <figure>
                <Skeleton height="150px" width="150px">
                    <img class="backdrop" src="/images/uploads/team-background.png" alt=""/>
                    <img class="stadium" src="/images/uploads/team-ground.png"/>
                </Skeleton>
            </figure>
            <div class="content">
                <h3 class="team-name">
                    <Skeleton width="160px"></Skeleton>
                </h3>
                <p class="team-stadium">
                    <Skeleton width="160px"></Skeleton>
                </p>
                <a class="team-link" href="#">&nbsp;</a>
                <div class="fav"><i class="fa fa-heart-o"></i></div>
            </div>
        </div>
    </SkeletonTheme>
</template>
