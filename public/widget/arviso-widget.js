/**
 * Arviso AR Widget SDK
 * Embed AR product viewers on any website
 * 
 * Usage:
 * <script src="https://your-domain.com/widget/arviso-widget.js" defer></script>
 * <div class="arviso-ar-widget" data-model-id="123"></div>
 */

(function () {
    'use strict';

    const ARVISO_BASE_URL = window.ARVISO_BASE_URL || window.location.origin;
    const MODEL_VIEWER_CDN = 'https://ajax.googleapis.com/ajax/libs/model-viewer/3.3.0/model-viewer.min.js';

    // Inject styles
    const injectStyles = () => {
        if (document.getElementById('arviso-widget-styles')) return;

        const styles = document.createElement('style');
        styles.id = 'arviso-widget-styles';
        styles.textContent = `
      .arviso-ar-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 28px;
        border: none;
        border-radius: 12px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
      }
      .arviso-ar-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
      }
      .arviso-ar-btn svg {
        width: 20px;
        height: 20px;
      }
      
      .arviso-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.9);
        z-index: 999999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
      }
      .arviso-modal-overlay.active {
        opacity: 1;
        visibility: visible;
      }
      
      .arviso-modal {
        position: relative;
        width: 100%;
        max-width: 800px;
        max-height: 90vh;
        background: #1e293b;
        border-radius: 20px;
        overflow: hidden;
        transform: scale(0.9);
        transition: transform 0.3s ease;
      }
      .arviso-modal-overlay.active .arviso-modal {
        transform: scale(1);
      }
      
      .arviso-modal-close {
        position: absolute;
        top: 16px;
        right: 16px;
        width: 44px;
        height: 44px;
        border: none;
        border-radius: 50%;
        background: rgba(0, 0, 0, 0.5);
        color: white;
        font-size: 24px;
        cursor: pointer;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s;
      }
      .arviso-modal-close:hover {
        background: rgba(0, 0, 0, 0.7);
      }
      
      .arviso-viewer-container {
        width: 100%;
        height: 500px;
        background: radial-gradient(circle at center, #334155, #1e293b);
      }
      .arviso-viewer-container model-viewer {
        width: 100%;
        height: 100%;
      }
      
      .arviso-modal-info {
        padding: 24px;
        color: white;
      }
      .arviso-modal-info h3 {
        margin: 0 0 8px;
        font-size: 22px;
        font-weight: 700;
      }
      .arviso-modal-info p {
        margin: 0;
        color: #94a3b8;
        font-size: 14px;
      }
      .arviso-modal-price {
        color: #34d399;
        font-size: 20px;
        font-weight: 700;
        margin-top: 12px;
      }
      
      .arviso-ar-launch {
        position: absolute;
        bottom: 100px;
        left: 50%;
        transform: translateX(-50%);
        padding: 16px 32px;
        border: none;
        border-radius: 16px;
        font-size: 16px;
        font-weight: 700;
        color: white;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
      }
      
      .arviso-powered {
        text-align: center;
        padding: 12px;
        font-size: 11px;
        color: #64748b;
        border-top: 1px solid rgba(255,255,255,0.1);
      }
      .arviso-powered a {
        color: #818cf8;
        text-decoration: none;
      }
      
      @media (max-width: 600px) {
        .arviso-viewer-container {
          height: 350px;
        }
        .arviso-ar-launch {
          bottom: 80px;
          padding: 14px 24px;
          font-size: 14px;
        }
      }
    `;
        document.head.appendChild(styles);
    };

    // Load model-viewer library
    const loadModelViewer = () => {
        return new Promise((resolve) => {
            if (customElements.get('model-viewer')) {
                resolve();
                return;
            }

            const script = document.createElement('script');
            script.type = 'module';
            script.src = MODEL_VIEWER_CDN;
            script.onload = () => {
                // Give it a moment to register
                setTimeout(resolve, 100);
            };
            document.head.appendChild(script);
        });
    };

    // Create AR icon SVG
    const arIconSVG = `
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <path d="M12 2L2 7l10 5 10-5-10-5z"/>
      <path d="M2 17l10 5 10-5"/>
      <path d="M2 12l10 5 10-5"/>
    </svg>
  `;

    // Fetch model data
    const fetchModelData = async (modelId) => {
        const response = await fetch(`${ARVISO_BASE_URL}/api/widget/${modelId}`);
        if (!response.ok) {
            throw new Error('Model not found');
        }
        return response.json();
    };

    // Create modal
    const createModal = (modelData) => {
        const existingModal = document.getElementById('arviso-modal');
        if (existingModal) existingModal.remove();

        const themeColor = modelData.company?.theme_color || '#6366f1';
        const arScale = modelData.ar_scale_locked ? 'fixed' : 'auto';

        const modal = document.createElement('div');
        modal.id = 'arviso-modal';
        modal.className = 'arviso-modal-overlay';
        modal.innerHTML = `
      <div class="arviso-modal">
        <button class="arviso-modal-close" onclick="ArvisoWidget.closeModal()">×</button>
        <div class="arviso-viewer-container">
          <model-viewer
            src="${ARVISO_BASE_URL}/storage/${modelData.file_path}"
            ${modelData.usdz_path ? `ios-src="${ARVISO_BASE_URL}/storage/${modelData.usdz_path}"` : ''}
            camera-controls
            auto-rotate
            ar
            ar-modes="scene-viewer quick-look webxr"
            ar-scale="${arScale}"
            shadow-intensity="0.8"
            exposure="1"
            camera-orbit="30deg 75deg 150%"
          >
            <button slot="ar-button" class="arviso-ar-launch" style="background: ${themeColor};">
              ${arIconSVG}
              Voir en Réalité Augmentée
            </button>
          </model-viewer>
        </div>
        <div class="arviso-modal-info">
          <h3>${modelData.name || 'Produit 3D'}</h3>
          ${modelData.description ? `<p>${modelData.description}</p>` : ''}
          ${modelData.price ? `<div class="arviso-modal-price">${formatPrice(modelData.price, modelData.currency)}</div>` : ''}
        </div>
        <div class="arviso-powered">
          Propulsé par <a href="https://arviso.com" target="_blank">ARVISO</a>
        </div>
      </div>
    `;

        document.body.appendChild(modal);

        // Close on overlay click
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                ArvisoWidget.closeModal();
            }
        });

        // Animate in
        requestAnimationFrame(() => {
            modal.classList.add('active');
        });

        // Close on escape
        document.addEventListener('keydown', handleEscape);
    };

    const handleEscape = (e) => {
        if (e.key === 'Escape') {
            ArvisoWidget.closeModal();
        }
    };

    const formatPrice = (price, currency = 'EUR') => {
        return new Intl.NumberFormat('fr-FR', {
            style: 'currency',
            currency: currency
        }).format(price);
    };

    // Initialize widget
    const initWidget = async (container) => {
        const modelId = container.dataset.modelId;
        if (!modelId) return;

        const buttonText = container.dataset.buttonText || 'Voir en 3D / AR';
        const buttonColor = container.dataset.buttonColor || '#6366f1';

        // Create button
        const button = document.createElement('button');
        button.className = 'arviso-ar-btn';
        button.style.background = buttonColor;
        button.style.color = 'white';
        button.innerHTML = `${arIconSVG} ${buttonText}`;

        button.addEventListener('click', async () => {
            button.disabled = true;
            button.innerHTML = `⏳ Chargement...`;

            try {
                await loadModelViewer();
                const modelData = await fetchModelData(modelId);
                createModal(modelData);
            } catch (error) {
                console.error('Arviso Widget Error:', error);
                alert('Impossible de charger le modèle 3D');
            } finally {
                button.disabled = false;
                button.innerHTML = `${arIconSVG} ${buttonText}`;
            }
        });

        container.appendChild(button);
    };

    // Public API
    window.ArvisoWidget = {
        init: () => {
            injectStyles();
            const containers = document.querySelectorAll('.arviso-ar-widget');
            containers.forEach(initWidget);
        },

        closeModal: () => {
            const modal = document.getElementById('arviso-modal');
            if (modal) {
                modal.classList.remove('active');
                setTimeout(() => modal.remove(), 300);
            }
            document.removeEventListener('keydown', handleEscape);
        },

        // Manual widget creation
        create: (elementOrSelector, modelId, options = {}) => {
            const container = typeof elementOrSelector === 'string'
                ? document.querySelector(elementOrSelector)
                : elementOrSelector;

            if (!container) return;

            container.classList.add('arviso-ar-widget');
            container.dataset.modelId = modelId;
            if (options.buttonText) container.dataset.buttonText = options.buttonText;
            if (options.buttonColor) container.dataset.buttonColor = options.buttonColor;

            injectStyles();
            initWidget(container);
        }
    };

    // Auto-init on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => ArvisoWidget.init());
    } else {
        ArvisoWidget.init();
    }
})();
