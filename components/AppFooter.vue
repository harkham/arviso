<template>
  <footer class="app-footer">
    <div class="container footer-content">
      <div class="copyright">
        © 2024 ARVISO. All rights reserved.
      </div>
      <div class="social-links">
        <a href="#" class="social-link">Twitter</a>
        <a href="#" class="social-link">Instagram</a>
        <a href="#" class="social-link">LinkedIn</a>
      </div>
    </div>
  </footer>
</template>

<style scoped>
.app-footer {
  width: 100%;
  padding: 40px 0;
  border-top: 1px solid var(--glass-border);
  background: var(--bg-secondary);
  margin-top: auto;
}

.container {
  max-width: var(--container-width);
  margin: 0 auto;
  padding: 0 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.copyright {
  color: var(--text-muted);
  font-size: 14px;
}

.social-links {
  display: flex;
  gap: 24px;
}

.social-link {
  color: var(--text-muted);
  text-decoration: none;
  font-size: 14px;
  transition: color 0.2s;
}

.social-link:hover {
  color: var(--primary);
}

@media (max-width: 600px) {
  .container {
    flex-direction: column;
    gap: 20px;
  }
}
</style>
