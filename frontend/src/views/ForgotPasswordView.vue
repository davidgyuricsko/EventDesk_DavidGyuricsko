<template>
  <div class="reset-container">
    <div class="reset-box">
      <h1>Forgot Password</h1>
      <p>Enter your email address to request a password reset token.</p>

      <form @submit.prevent="requestReset">
        <div class="form-group">
          <label for="email">Email</label>
          <input id="email" v-model="email" type="email" required />
        </div>

        <button type="submit">Request Reset</button>
      </form>

      <div v-if="resetToken" class="token-box">
        <p><strong>Reset token:</strong></p>
        <p>{{ resetToken }}</p>
        <p class="hint">
          Copy this token and use it on the Reset Password page.
        </p>
        <router-link to="/reset-password">Go to Reset Password</router-link>
      </div>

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
const resetToken = ref('')
const successMessage = ref('')
const errorMessage = ref('')

const requestReset = async () => {
  successMessage.value = ''
  errorMessage.value = ''
  resetToken.value = ''

  try {
    const response = await axios.post('http://127.0.0.1:8000/api/password-reset-request', {
      email: email.value
    })

    successMessage.value = response.data.message
    resetToken.value = response.data.reset_token
  } catch (error) {
    console.error('Password reset request error:', error)
    errorMessage.value =
      error.response?.data?.message || 'Could not request password reset.'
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

.token-box {
  margin-top: 20px;
  padding: 15px;
  background: #eef6ff;
  border-radius: 8px;
  word-break: break-all;
}

.hint {
  margin-top: 10px;
  font-size: 14px;
  color: #555;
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