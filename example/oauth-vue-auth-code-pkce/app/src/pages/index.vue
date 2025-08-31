<!-- eslint-disable vue/multi-word-component-names -->
<template>
  <div class="pa-5">
    <v-card>
      <v-card-title>
        OAuth 2.0 PKCE
      </v-card-title>

      <v-card-text>
        <v-btn
        text="login"
        color="primary"
        variant="elevated"
        :href="loginBtn"
        ></v-btn>
      </v-card-text>
    </v-card>
  </div>

</template>

<script setup>
  //
  import { ref } from 'vue'
  import randomstring from "randomstring"
  import CryptoJS from "crypto-js"

  const auth_url = import.meta.env.VITE_AUTH_URL
  const app_id = import.meta.env.VITE_APP_ID
  const callback_url = import.meta.env.VITE_CALLBACK_URL
  const scope = import.meta.env.VITE_SCOPE

  const code_verifier = randomstring.generate(64)
  sessionStorage.setItem('code_verifier',code_verifier)

  const code_challenge =  CryptoJS.SHA256(code_verifier).toString(CryptoJS.enc.Base64).replace(/=/g, '').replace(/\+/g, '-').replace(/\//g, '_')

  const loginUrl = `${auth_url}?client_id=${app_id}&redirect_uri=${callback_url}&response_type=code&code_challenge_method=S256&code_challenge=${code_challenge}&scope=${scope}` 
  const loginBtn = ref(loginUrl)

</script>
