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
    <p v-if="successMessage" class="success">{{ successMessage }}</p>

    <div v-if="loading">Loading support requests...</div>

    <div v-else-if="requests.length === 0" class="empty-state">
      No support requests found.
    </div>

    <div
      v-else
      v-for="request in requests"
      :key="request.id"
      class="request-card"
    >
      <p><strong>Request ID:</strong> {{ request.id }}</p>
      <p><strong>User:</strong> {{ request.user?.name || 'Unknown User' }}</p>
      <p><strong>Question:</strong> {{ request.question || 'No question provided' }}</p>
      <p><strong>Status:</strong> {{ request.status || 'pending' }}</p>

      <div v-if="request.response" class="existing-response">
        <p><strong>Current response:</strong></p>
        <p>{{ request.response }}</p>
      </div>

      <textarea
        v-model="request.response"
        placeholder="Type response here..."
        rows="4"
      ></textarea>

      <div class="button-row">
        <button @click="sendResponse(request)">Send Response</button>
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
const successMessage = ref('')
const loading = ref(false)

const api = axios.create({
  baseURL: 'http://127.0.0.1:8000/api'
})

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  config.headers.Accept = 'application/json'
  return config
})

const fetchRequests = async () => {
  loading.value = true
  errorMessage.value = ''
  successMessage.value = ''

  try {
    const res = await api.get('/support-requests')
    console.log('Support requests response:', res.data)

    if (Array.isArray(res.data)) {
      requests.value = res.data
    } else if (Array.isArray(res.data.data)) {
      requests.value = res.data.data
    } else {
      requests.value = []
    }
  } catch (error) {
    console.error('Fetch support requests error:', error)
    console.log('Error response:', error.response)
    errorMessage.value = 'Could not load support requests.'
  } finally {
    loading.value = false
  }
}

const sendResponse = async (request) => {
  errorMessage.value = ''
  successMessage.value = ''

  try {
    await api.put(`/support-requests/${request.id}`, {
      response: request.response || '',
      status: request.status || 'open'
    })

    successMessage.value = `Response sent for request #${request.id}.`
    await fetchRequests()
  } catch (error) {
    console.error('Send response error:', error)
    console.log('Error response:', error.response)
    errorMessage.value = 'Could not send response.'
  }
}

const markResolved = async (request) => {
  errorMessage.value = ''
  successMessage.value = ''

  try {
    await api.put(`/support-requests/${request.id}`, {
      status: 'resolved',
      response: request.response || ''
    })

    successMessage.value = `Request #${request.id} marked as resolved.`
    await fetchRequests()
  } catch (error) {
    console.error('Update support request error:', error)
    console.log('Error response:', error.response)
    errorMessage.value = 'Could not update support request.'
  }
}

const logout = async () => {
  try {
    await api.post('/logout')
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
  display: flex;
  gap: 10px;
}

button {
  padding: 10px 14px;
  cursor: pointer;
}

.error {
  color: red;
  margin-bottom: 15px;
}

.success {
  color: green;
  margin-bottom: 15px;
}

.empty-state {
  padding: 20px;
  background: #f7f7f7;
  border-radius: 8px;
}

.existing-response {
  margin-top: 12px;
  padding: 10px;
  background: #eef6ff;
  border-radius: 6px;
}
</style>