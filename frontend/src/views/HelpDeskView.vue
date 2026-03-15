<template>
  <div class="helpdesk-page">
    <div class="top-bar">
      <button class="nav-btn" @click="goDashboard">Dashboard</button>
      <button class="nav-btn human-btn" @click="requestHumanSupport">
        Talk to a Human
      </button>
      <button class="nav-btn logout" @click="logout">Logout</button>
    </div>

    <div class="helpdesk-card">
      <h1>Help Desk</h1>
      <p class="subtitle">Ask a question about using EventDesk.</p>

      <p v-if="errorMessage" class="error">{{ errorMessage }}</p>
      <p v-if="successMessage" class="success">{{ successMessage }}</p>

      <div class="chat-box">
        <div
          v-for="(message, index) in messages"
          :key="index"
          :class="['message', message.sender]"
        >
          {{ message.text }}
        </div>
      </div>

      <div class="input-row">
        <input
          v-model="userInput"
          type="text"
          placeholder="Type your question..."
          @keyup.enter="sendMessage"
        />
        <button @click="sendMessage">Send</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()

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

const userInput = ref('')
const errorMessage = ref('')
const successMessage = ref('')
const currentSupportRequestId = ref(null)
const shownAgentResponses = ref([])

const messages = ref([
  {
    sender: 'bot',
    text: 'Hello! I am the EventDesk Help Desk. Ask me things like "how do I create an event?" or "how do I log out?" If you need a real person, type "human" or click "Talk to a Human".'
  }
])

let pollInterval = null

const loadExistingSupportRequest = async () => {
  try {
    const res = await api.get('/my-support-requests')
    const requests = Array.isArray(res.data) ? res.data : []

    if (requests.length > 0) {
      const latestRequest = requests[0]
      currentSupportRequestId.value = latestRequest.id

      messages.value.push({
        sender: 'user',
        text: latestRequest.question
      })

      messages.value.push({
        sender: 'bot',
        text: 'Your request has already been forwarded to a human support agent.'
      })

      if (latestRequest.response) {
        messages.value.push({
          sender: 'bot',
          text: `Agent reply: ${latestRequest.response}`
        })
        shownAgentResponses.value.push(latestRequest.id)
      }

      if (!pollInterval) {
        pollInterval = setInterval(fetchMySupportRequests, 3000)
      }
    }
  } catch (error) {
    console.error('Load existing support request error:', error)
  }
}

const fetchMySupportRequests = async () => {
  try {
    const res = await api.get('/my-support-requests')
    const requests = Array.isArray(res.data) ? res.data : []

    if (!currentSupportRequestId.value || requests.length === 0) return

    const currentRequest = requests.find(
      (request) => request.id === currentSupportRequestId.value
    )

    if (
      currentRequest &&
      currentRequest.response &&
      !shownAgentResponses.value.includes(currentRequest.id)
    ) {
      messages.value.push({
        sender: 'bot',
        text: `Agent reply: ${currentRequest.response}`
      })
      shownAgentResponses.value.push(currentRequest.id)
    }
  } catch (error) {
    console.error('Fetch support requests error:', error)
  }
}

const createSupportRequest = async (questionText) => {
  try {
    const res = await api.post('/support-requests', {
      question: questionText
    })

    successMessage.value = 'Your request has been sent to a human agent.'

    messages.value.push({
      sender: 'bot',
      text: 'I have forwarded your request to a human support agent. They can now see it on the agent support page.'
    })

    if (res.data?.id) {
      currentSupportRequestId.value = res.data.id
    }

    if (!pollInterval) {
      pollInterval = setInterval(fetchMySupportRequests, 3000)
    }
  } catch (error) {
    console.error('Create support request error:', error)
    errorMessage.value = 'Could not send your request to a human agent.'
  }
}

const requestHumanSupport = async () => {
  errorMessage.value = ''
  successMessage.value = ''

  if (currentSupportRequestId.value) {
    successMessage.value = 'You already have an active support request.'
    return
  }

  const latestUserMessage =
    [...messages.value].reverse().find((msg) => msg.sender === 'user')?.text ||
    'User requested human support.'

  await createSupportRequest(latestUserMessage)
}

const sendMessage = async () => {
  const text = userInput.value.trim()
  if (!text) return

  errorMessage.value = ''
  successMessage.value = ''

  messages.value.push({
    sender: 'user',
    text
  })

  const lowerText = text.toLowerCase()

  let response =
    "Sorry, I couldn't find an exact answer. You can ask for a human agent if you need more help."

  if (lowerText.includes('create') && lowerText.includes('event')) {
    response =
      'To create an event, go to the Dashboard, fill in the title, date, and description fields, then click the button to save the event.'
  } else if (
    (lowerText.includes('edit') || lowerText.includes('update')) &&
    lowerText.includes('event')
  ) {
    response =
      'To edit an event, go to the Dashboard, find the event you want to change, click Edit, update the title, date, or description, then save your changes.'
  } else if (
    (lowerText.includes('delete') || lowerText.includes('remove')) &&
    lowerText.includes('event')
  ) {
    response =
      'To delete an event, go to the Dashboard, find the event you want to remove, and click Delete.'
  } else if (lowerText.includes('log out') || lowerText.includes('logout')) {
    response =
      'To log out, click the Logout button in the top-right area of the page.'
  } else if (lowerText.includes('dashboard')) {
    response =
      'The Dashboard is where you can view, create, edit, and delete your events.'
  } else if (lowerText.includes('help')) {
    response =
      'You can ask me about creating events, editing events, deleting events, using the dashboard, or logging out.'
  }

  const wantsHuman =
    lowerText.includes('human') ||
    lowerText.includes('agent') ||
    lowerText.includes('person') ||
    lowerText.includes('real person')

  if (wantsHuman) {
    if (currentSupportRequestId.value) {
      messages.value.push({
        sender: 'bot',
        text: 'You already have an active support request with a human agent.'
      })
      userInput.value = ''
      return
    }

    messages.value.push({
      sender: 'bot',
      text: 'No problem — I will forward your message to a human support agent.'
    })

    await createSupportRequest(text)

    userInput.value = ''
    return
  }

  messages.value.push({
    sender: 'bot',
    text: response
  })

  userInput.value = ''
}

const goDashboard = () => {
  router.push('/dashboard')
}

const logout = async () => {
  try {
    await api.post('/logout')
  } catch (error) {
    console.error('Logout failed:', error)
  }

  localStorage.removeItem('token')
  router.push('/login')
}

onMounted(async () => {
  await loadExistingSupportRequest()
})

onBeforeUnmount(() => {
  if (pollInterval) clearInterval(pollInterval)
})
</script>

<style scoped>
.helpdesk-page {
  min-height: 100vh;
  background: #f4f6f8;
  padding: 30px;
  box-sizing: border-box;
}

.top-bar {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-bottom: 20px;
}

.nav-btn {
  padding: 10px 16px;
  border: none;
  border-radius: 8px;
  background: #2563eb;
  color: white;
  cursor: pointer;
  font-size: 14px;
}

.nav-btn.logout {
  background: #dc2626;
}

.nav-btn.human-btn {
  background: #7c3aed;
}

.helpdesk-card {
  max-width: 800px;
  margin: 0 auto;
  background: white;
  padding: 24px;
  border-radius: 16px;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
}

h1 {
  margin: 0 0 8px 0;
}

.subtitle {
  margin: 0 0 20px 0;
  color: #666;
}

.chat-box {
  height: 400px;
  overflow-y: auto;
  border: 1px solid #ddd;
  border-radius: 12px;
  padding: 16px;
  background: #fafafa;
  margin-bottom: 16px;
}

.message {
  max-width: 75%;
  padding: 10px 14px;
  margin-bottom: 12px;
  border-radius: 14px;
  line-height: 1.4;
}

.message.user {
  margin-left: auto;
  background: #dbeafe;
  text-align: right;
}

.message.bot {
  margin-right: auto;
  background: #e5e7eb;
}

.input-row {
  display: flex;
  gap: 10px;
}

.input-row input {
  flex: 1;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 10px;
  font-size: 14px;
}

.input-row button {
  padding: 12px 18px;
  border: none;
  border-radius: 10px;
  background: #16a34a;
  color: white;
  cursor: pointer;
  font-size: 14px;
}

.error {
  color: red;
  margin-bottom: 12px;
}

.success {
  color: green;
  margin-bottom: 12px;
}
</style>