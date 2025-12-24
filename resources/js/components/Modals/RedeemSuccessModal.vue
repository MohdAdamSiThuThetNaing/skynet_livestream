<script type="text/ecmascript-6">
    export default {
        /**
         * The component's data.
         */
        data: () => ({
            loading: false
        }),

        computed: {
        },

        methods: {
            reload() {
                window.location.reload();
            }
        }
    }
</script>

<template>
    <div class="sn-modal modal fade" id="modal-redeem-success" tabindex="-1" aria-labelledby="sn-modal" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content success">
                <img class="sn-modal-close" src="/images/icons/cancel.png" alt="" data-bs-dismiss="modal" aria-label="Close"/>
                <img class="sn-modal-success" src="/images/svg/gift_box.svg" alt="" width="100%"/>
                <h3 class="txt-md txt-primary">{{ $t('modal.redeem_success.header') }}</h3>
                <p>{{ $t('modal.redeem_success.body') }}</p>
                <br/>
                <div class="context-bottom justify-content-center">
                    <button class="btn dismiss-modal" @click="reload">{{ $t('modal.buttons.close') }}</button>
                </div>
            </div>
        </div>
    </div>
</template>
