<template>
  <div class="container">
    <div class="top-bar">
      <h1>Agent Support Requests</h1>
      <div class="top-buttons">
        <router-link to="/dashboard">Dashboard</router-link>
        <router-link to="/helpdesk">Help Desk</router-link>
        <button @click="logout">Logout</button>
      </div>
    </div>

    <p v-if="errorMessage" class="error">{{ errorMessage }}</p>

    <div v-if="requests.length === 0">
      No support requests found.
    </div>

    <div
      v-for="request in requests"
      :key="request.id"
      class="request-card"
    >
      <p><strong>User:</strong> {{ request.user?.name || 'Unknown User' }}</p>
      <p><strong>Question:</strong> {{ request.question }}</p>
      <p><strong>Status:</strong> {{ request.status }}</p>

      <textarea
        v-model="request.response"
        placeholder="Type response here..."
        rows="3"
      ></textarea>

      <div class="button-row">
        <button @click="markResolved(request)">Mark Resolved</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { useRouter } from 'vue-router'

const router = useRouter()
const requests = ref([])
const errorMessage = ref('')

const fetchRequests = async () => {
  try {
    const res = await axios.get('http://127.0.0.1:8000/api/support-requests')
    requests.value = res.data
  } catch (error) {
    console.error('Fetch support requests error:', error)
    errorMessage.value = 'Could not load support requests.'
  }
}

const markResolved = async (request) => {
  try {
    await axios.put(`http://127.0.0.1:8000/api/support-requests/${request.id}`, {
      status: 'resolved',
      response: request.response || ''
    })

    await fetchRequests()
  } catch (error) {
    console.error('Update support request error:', error)
    errorMessage.value = 'Could not update support request.'
  }
}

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

onMounted(fetchRequests)
</script>

<style scoped>
.container {
  max-width: 1000px;
  margin: 40px auto;
  font-family: Arial, sans-serif;
}

.top-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
}

.top-buttons {
  display: flex;
  gap: 12px;
  align-items: center;
}

.request-card {
  border: 1px solid #ddd;
  border-radius: 8px;
  background: #fafafa;
  padding: 20px;
  margin-bottom: 16px;
}

textarea {
  width: 100%;
  margin-top: 10px;
  padding: 10px;
  box-sizing: border-box;
}

.button-row {
  margin-top: 10px;
}

button {
  padding: 10px 14px;
  cursor: pointer;
}

.error {
  color: red;
  margin-bottom: 15px;
}
</style>