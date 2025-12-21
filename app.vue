<template>
  <NuxtLayout>
    <NuxtErrorBoundary>
      <NuxtPage />
      <template #error="{ error }">
        <div style="padding: 20px; color: red;">
          <h2>An error occurred:</h2>
          <pre>{{ error }}</pre>
        </div>
      </template>
    </NuxtErrorBoundary>
    <ToastNotifications />
  </NuxtLayout>
</template>

<style>
:root {
  /* ARVISO Brand Colors */
  --primary: #6366f1; /* Indigo 500 */
  --primary-dark: #4338ca; /* Indigo 700 */
  --secondary: #ec4899; /* Pink 500 */
  --accent: #8b5cf6; /* Violet 500 */
  
  /* Backgrounds */
  --bg-color: #0f172a; /* Slate 900 */
  --bg-secondary: #1e293b; /* Slate 800 */
  --glass-bg: rgba(30, 41, 59, 0.7);
  --glass-border: rgba(255, 255, 255, 0.1);
  
  /* Text */
  --text-color: #f8fafc; /* Slate 50 */
  --text-muted: #94a3b8; /* Slate 400 */
  
  /* Spacing & Layout */
  --container-width: 1200px;
  --header-height: 80px;
}

body {
  margin: 0;
  padding: 0;
  font-family: 'Outfit', sans-serif;
  background-color: var(--bg-color);
  color: var(--text-color);
  height: 100vh;
  width: 100vw;
  overflow-x: hidden;
  -webkit-font-smoothing: antialiased;
}

*, *::before, *::after {
  box-sizing: border-box;
}

/* Scrollbar Styling */
::-webkit-scrollbar {
  width: 8px;
}
::-webkit-scrollbar-track {
  background: var(--bg-color);
}
::-webkit-scrollbar-thumb {
  background: var(--bg-secondary);
  border-radius: 4px;
}
::-webkit-scrollbar-thumb:hover {
  background: var(--primary);
}
</style>
