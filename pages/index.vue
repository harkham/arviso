<template>
  <div class="page-wrapper">
    <AppHeader />
    
    <main>
      <!-- Hero Section -->
      <section class="hero">
        <div class="container hero-content">
          <div class="hero-text">
            <h1 class="hero-title">
              Bring your products to <span class="gradient-text">Life</span> in AR.
            </h1>
            <p class="hero-subtitle">
              Experience the future of e-commerce. No app required. Convert visitors into customers with immersive 3D & Augmented Reality.
            </p>
            <div class="hero-cta">
              <NuxtLink to="/signup" class="btn btn-primary btn-lg">Start Free Trial</NuxtLink>
              <button class="btn btn-outline btn-lg">Watch Demo</button>
            </div>
          </div>
          
          <div class="hero-model">
            <div class="model-wrapper">
              <ClientOnly>
                <ModelViewer 
                  src="https://modelviewer.dev/shared-assets/models/Astronaut.glb"
                  ios-src="https://modelviewer.dev/shared-assets/models/Astronaut.usdz"
                  alt="A 3D model of an astronaut"
                />
              </ClientOnly>
            </div>
          </div>
        </div>
        
        <!-- Background Elements -->
        <div class="glow glow-1"></div>
        <div class="glow glow-2"></div>
      </section>

      <!-- Features Section (Placeholder) -->
      <section class="features">
        <div class="container">
          <div class="feature-card">
            <h3>Universal Compatibility</h3>
            <p>Works on iPhone and Android without installing any app.</p>
          </div>
          <div class="feature-card">
            <h3>Boost Conversion</h3>
            <p>Customers are 94% more likely to buy after viewing in AR.</p>
          </div>
          <div class="feature-card">
            <h3>Easy Integration</h3>
            <p>Copy and paste one line of code to add to your store.</p>
          </div>
        </div>
      </section>
    </main>

    <AppFooter />
  </div>
</template>

<style scoped>
.page-wrapper {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.hero {
  position: relative;
  padding: 160px 0 100px;
  overflow: hidden;
  min-height: 90vh;
  display: flex;
  align-items: center;
}

.container {
  max-width: var(--container-width);
  margin: 0 auto;
  padding: 0 20px;
}

.hero-content {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 60px;
  align-items: center;
  position: relative;
  z-index: 10;
}

.hero-title {
  font-size: 64px;
  line-height: 1.1;
  font-weight: 800;
  margin-bottom: 24px;
  letter-spacing: -2px;
}

.gradient-text {
  background: linear-gradient(135deg, #818cf8 0%, #c084fc 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.hero-subtitle {
  font-size: 20px;
  color: var(--text-muted);
  margin-bottom: 40px;
  line-height: 1.6;
  max-width: 500px;
}

.hero-cta {
  display: flex;
  gap: 20px;
}

.btn {
  padding: 16px 32px;
  border-radius: 16px;
  font-weight: 600;
  font-size: 16px;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
  border: none;
}

.btn-lg {
  font-size: 18px;
}

.btn-primary {
  background: var(--primary);
  color: white;
  box-shadow: 0 4px 20px rgba(99, 102, 241, 0.4);
}

.btn-primary:hover {
  background: var(--primary-dark);
  transform: translateY(-2px);
  box-shadow: 0 8px 30px rgba(99, 102, 241, 0.6);
}

.btn-outline {
  background: transparent;
  border: 1px solid var(--glass-border);
  color: var(--text-color);
}

.btn-outline:hover {
  border-color: var(--text-color);
  background: rgba(255, 255, 255, 0.05);
}

.model-wrapper {
  width: 100%;
  height: 600px;
  background: radial-gradient(circle at center, rgba(99, 102, 241, 0.1) 0%, transparent 70%);
  border-radius: 30px;
  position: relative;
}

.glow {
  position: absolute;
  width: 600px;
  height: 600px;
  border-radius: 50%;
  filter: blur(100px);
  opacity: 0.2;
  z-index: 0;
}

.glow-1 {
  background: var(--primary);
  top: -200px;
  left: -200px;
}

.glow-2 {
  background: var(--secondary);
  bottom: 0;
  right: -100px;
}

.features {
  padding: 100px 0;
  background: var(--bg-secondary);
}

.features .container {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 40px;
}

.feature-card {
  padding: 30px;
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  border-radius: 20px;
}

.feature-card h3 {
  font-size: 20px;
  margin-bottom: 12px;
  color: var(--text-color);
}

.feature-card p {
  color: var(--text-muted);
  line-height: 1.5;
}

@media (max-width: 900px) {
  .hero-content {
    grid-template-columns: 1fr;
    text-align: center;
  }
  
  .hero-subtitle {
    margin: 0 auto 40px;
  }
  
  .hero-cta {
    justify-content: center;
  }
  
  .features .container {
    grid-template-columns: 1fr;
  }
  
  .model-wrapper {
    height: 400px;
  }

  .hero-title {
    font-size: 42px;
  }
}
</style>
