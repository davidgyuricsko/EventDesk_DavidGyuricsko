<template>
  <div class="dashboard-container">
    <h1>Dashboard</h1>

    <div class="nav-links">
      <router-link to="/events">Go to Events</router-link>
      <router-link to="/helpdesk">Go to Help Desk</router-link>
      <router-link to="/agent">Go to Agent Page</router-link>
      <button @click="logout">Logout</button>
    </div>
  </div>
</template>

<script setup>
import axios from 'axios'
import { useRouter } from 'vue-router'

const router = useRouter()

const logout = async () => {
  try {
    await axios.post('http://127.0.0.1:8000/api/logout')
  } catch (error) {
    console.error('Logout request failed:', error)
  }

  localStorage.removeItem('token')
  delete axios.defaults.headers.common['Authorization']
  router.push('/login')
}
</script>

<style scoped>
.dashboard-container {
  padding: 40px;
  font-family: Arial, sans-serif;
}

.nav-links {
  display: flex;
  gap: 16px;
  margin-top: 20px;
  align-items: center;
}

button {
  padding: 10px 14px;
  cursor: pointer;
}
</style>