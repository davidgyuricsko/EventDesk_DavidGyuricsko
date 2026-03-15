<template>
  <div class="reset-container">
    <div class="reset-box">
      <h1>Reset Password</h1>
      <p>Enter your email, reset token, and new password.</p>

      <form @submit.prevent="resetPassword">
        <div class="form-group">
          <label for="email">Email</label>
          <input id="email" v-model="email" type="email" required />
        </div>

        <div class="form-group">
          <label for="token">Reset Token</label>
          <input id="token" v-model="token" type="text" required />
        </div>

        <div class="form-group">
          <label for="password">New Password</label>
          <input id="password" v-model="password" type="password" required />
        </div>

        <div class="form-group">
          <label for="password_confirmation">Confirm New Password</label>
          <input
            id="password_confirmation"
            v-model="passwordConfirmation"
            type="password"
            required
          />
        </div>

        <button type="submit">Reset Password</button>
      </form>

      <p v-if="successMessage" class="success">{{ successMessage }}</p>
      <p v-if="errorMessage" class="error">{{ errorMessage }}</p>

      <p class="back-link">
        <router-link to="/">Back to Login</router-link>
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'

const email = ref('')
const token = ref('')
const password = ref('')
const passwordConfirmation = ref('')
const successMessage = ref('')
const errorMessage = ref('')

const resetPassword = async () => {
  successMessage.value = ''
  errorMessage.value = ''

  try {
    const response = await axios.post('http://127.0.0.1:8000/api/password-reset', {
      email: email.value,
      token: token.value,
      password: password.value,
      password_confirmation: passwordConfirmation.value
    })

    successMessage.value = response.data.message
  } catch (error) {
    console.error('Reset password error:', error)
    errorMessage.value =
      error.response?.data?.message || 'Could not reset password.'
  }
}
</script>

<style scoped>
.reset-container {
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: #f4f4f4;
}

.reset-box {
  width: 420px;
  background: white;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

h1 {
  margin-bottom: 15px;
  text-align: center;
}

.form-group {
  margin-bottom: 15px;
}

label {
  display: block;
  margin-bottom: 6px;
}

input {
  width: 100%;
  padding: 10px;
  box-sizing: border-box;
}

button {
  width: 100%;
  padding: 10px;
  cursor: pointer;
}

.success {
  color: green;
  margin-top: 15px;
  text-align: center;
}

.error {
  color: red;
  margin-top: 15px;
  text-align: center;
}

.back-link {
  margin-top: 15px;
  text-align: center;
}
</style>