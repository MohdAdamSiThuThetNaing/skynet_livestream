<template>
    <div>
        <img class="video-picture img-countdown" src="/images/uploads/playposter.png" alt="">
        <div class="coming-soon">
            <h3 class="mb-2">{{ $t('match.not_in_service_area.title') }}</h3>
            <p class="fs-5 fw-bold">{{ $t('match.not_in_service_area.description') }}</p>
            <div class="mx-3">
                <span>{{ $t('match.not_in_service_area.sub1') }}</span>
                <ol>
                    <li>{{ $t('match.not_in_service_area.sub2') }}</li>
                    <li v-html="$t('match.not_in_service_area.sub3')"></li>
                </ol>
            </div>
        </div>
    </div>
</template>
