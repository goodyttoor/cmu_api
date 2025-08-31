<!-- eslint-disable vue/multi-word-component-names -->
<template>
    <div>
        <v-card>
            <v-card-text>
                {{ display }}
            </v-card-text>
        </v-card>
        <v-card>
            <v-card-text>
                <v-btn @click="logout" color="red" >Logout</v-btn>
            </v-card-text>
            </v-card>
    </div>        
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'
import { onMounted } from 'vue'

const display = ref(false)

const basic_user_info = async (access_token) => {
    try {
        const options= {
            method: 'GET',
            url: import.meta.env.VITE_BASICINFO_URL,
            headers: {'Authorization': `Bearer ${access_token}`},
        }
        const {data} = await axios.request(options)
        return data
    } catch (error) {
        return error
    }
}

const logout = () => {
    sessionStorage.removeItem('access_token')
    location.href = import.meta.env.VITE_LOGOUT_URL
}

onMounted(async () => {
    const access_token = sessionStorage.getItem('access_token')
    display.value = await basic_user_info(access_token)
})

</script>