<template>
  <div class="container">

    <div class="top-bar">
      <h1>Events</h1>
      <div class="buttons">
        <router-link to="/dashboard">Dashboard</router-link>
        <router-link to="/helpdesk">Help Desk</router-link>
        <button @click="logout">Logout</button>
      </div>
    </div>

    <form @submit.prevent="createEvent" class="event-form">
      <input v-model="newEvent.title" placeholder="Event title" required />
      <input v-model="newEvent.occurrence" type="date" required />
      <input v-model="newEvent.description" placeholder="Description" />
      <button type="submit">Add Event</button>
    </form>

    <ul class="event-list">
      <li v-for="event in events" :key="event.id" class="event-card">
        <div v-if="editingId === event.id">
          <input v-model="editEvent.title" />
          <input v-model="editEvent.occurrence" type="date" />
          <input v-model="editEvent.description" />

          <div class="buttons">
            <button @click="updateEvent(event.id)">Save</button>
            <button @click="cancelEdit">Cancel</button>
          </div>
        </div>

        <div v-else>
          <h3>{{ event.title }}</h3>
          <p><strong>Date:</strong> {{ event.occurrence }}</p>
          <p>{{ event.description }}</p>

          <div class="buttons">
            <button @click="startEdit(event)">Edit</button>
            <button @click="deleteEvent(event.id)">Delete</button>
          </div>
        </div>
      </li>
    </ul>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { useRouter } from 'vue-router'

const router = useRouter()

const events = ref([])

const newEvent = ref({
  title: '',
  occurrence: '',
  description: ''
})

const editingId = ref(null)

const editEvent = ref({
  title: '',
  occurrence: '',
  description: ''
})

const fetchEvents = async () => {
  const res = await axios.get('http://127.0.0.1:8000/api/events')
  events.value = res.data
}

const createEvent = async () => {
  await axios.post('http://127.0.0.1:8000/api/events', {
    title: newEvent.value.title,
    occurrence: newEvent.value.occurrence,
    description: newEvent.value.description
  })

  newEvent.value = {
    title: '',
    occurrence: '',
    description: ''
  }

  await fetchEvents()
}

const startEdit = (event) => {
  editingId.value = event.id

  editEvent.value = {
    title: event.title,
    occurrence: event.occurrence,
    description: event.description
  }
}

const cancelEdit = () => {
  editingId.value = null
}

const updateEvent = async (id) => {
  await axios.put(`http://127.0.0.1:8000/api/events/${id}`, {
    title: editEvent.value.title,
    occurrence: editEvent.value.occurrence,
    description: editEvent.value.description
  })

  editingId.value = null

  await fetchEvents()
}

const deleteEvent = async (id) => {
  await axios.delete(`http://127.0.0.1:8000/api/events/${id}`)

  await fetchEvents()
}

const logout = async () => {
  try {
    await axios.post('http://127.0.0.1:8000/api/logout')
  } catch {}

  localStorage.removeItem('token')
  delete axios.defaults.headers.common['Authorization']

  router.push('/login')
}

onMounted(async () => {
  const token = localStorage.getItem('token')

  if (token) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`
  }

  await fetchEvents()
})
</script>

<style scoped>
.container {
  max-width: 900px;
  margin: 40px auto;
  font-family: Arial;
}

.top-bar {
  display: flex;
  justify-content: space-between;
  margin-bottom: 20px;
}

.event-form {
  display: flex;
  gap: 10px;
  margin-bottom: 30px;
}

input {
  padding: 8px;
}

button {
  padding: 8px 12px;
}

.event-list {
  list-style: none;
  padding: 0;
}

.event-card {
  border: 1px solid #ddd;
  padding: 15px;
  margin-bottom: 12px;
  border-radius: 8px;
}

.buttons {
  margin-top: 10px;
  display: flex;
  gap: 10px;
}
</style>