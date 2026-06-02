<template>
    <div></div>
</template>

<script>
    export default {
        name: "Init",
        mounted : function () {
            let OneSignal = window.OneSignal || [];
            OneSignal.push(function() {
                OneSignal.init({
                    appId: "2ec02b84-251e-46b0-b50b-e9184151ea72",
                });
            });
        }
    }
</script>

<style scoped>

</style>
