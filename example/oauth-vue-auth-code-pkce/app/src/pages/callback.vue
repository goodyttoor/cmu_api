<!-- eslint-disable vue/multi-word-component-names -->
<template>
<div class="ps-5" v-if="loading">
    Processing log in......
</div>
<v-card>
    <v-card-text>
        {{ display }}
    </v-card-text>
</v-card>

<div>
    <v-btn
        text="home"
        color="primary"
        variant="elevated"
        href="/"
        ></v-btn>
</div>
</template>

<script setup>
import { ref } from 'vue'
import { onMounted } from 'vue'
import axios from 'axios'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()


const loading = ref(true)
const display = ref(false)

const get_access_toknen = async () => {
    try {
        const options = {
            method: 'POST',
            url: import.meta.env.VITE_TOKEN_URL,
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            data: {
                client_id: import.meta.env.VITE_APP_ID,
                scope: import.meta.env.VITE_SCOPE,
                code: route.query.code,
                redirect_uri: import.meta.env.VITE_CALLBACK_URL,
                grant_type: 'authorization_code',
                code_verifier: sessionStorage.getItem('code_verifier')
            }
        }
        const {data} = await axios.request(options)
        sessionStorage.clear()
        sessionStorage.setItem('access_token',data.access_token)
        router.push('/main')        
        return
    } catch (error) {
        return error
    }

}

onMounted(async () => {
    display.value = await get_access_toknen()
})
</script>