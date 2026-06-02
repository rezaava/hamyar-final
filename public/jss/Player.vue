<template>
    <div><p></p></div>
</template>

<script>
    export default {
        name: "Player",
        mounted : function () {
            let OneSignal = window.OneSignal || [];
            OneSignal.push(function() {
                OneSignal.init({
                    appId: "2ec02b84-251e-46b0-b50b-e9184151ea72",
                });
                OneSignal.getUserId(function(id){
                    axios.post('/checkPlayerId',{
                        player_id : id,
                    }).then(response => {
                        console.log(response);
                    }).catch(error => {
                        console.log(error);
                    });
                });
            }.bind(this));
        }
    }
</script>

<style scoped>

</style>
