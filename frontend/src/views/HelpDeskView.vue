<template>
  <div class="helpdesk-page">
    <div class="top-bar">
      <button class="nav-btn" @click="goDashboard">Dashboard</button>
      <button class="nav-btn logout" @click="logout">Logout</button>
    </div>

    <div class="helpdesk-card">
      <h1>Help Desk</h1>
      <p class="subtitle">Ask a question about using EventDesk.</p>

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
import { ref } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const userInput = ref('')
const messages = ref([
  {
    sender: 'bot',
    text: 'Hello! I am the EventDesk Help Desk. Ask me things like "how do I create an event?" or "how do I log out?"'
  }
])

const sendMessage = () => {
  const text = userInput.value.trim()

  if (!text) return

  messages.value.push({
    sender: 'user',
    text
  })

  const lowerText = text.toLowerCase()
  let response = "Sorry, I couldn't find an exact answer. Try asking about creating, editing, deleting events, or logging out."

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

  messages.value.push({
    sender: 'bot',
    text: response
  })

  userInput.value = ''
}

const goDashboard = () => {
  router.push('/dashboard')
}

const logout = () => {
  localStorage.removeItem('token')
  router.push('/')
}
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
</style>