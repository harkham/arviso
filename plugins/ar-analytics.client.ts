export default defineNuxtPlugin(() => {
    if (import.meta.server) return

    window.addEventListener('ar-status', (event: any) => {
        if (event.detail.status === 'session-started') {
            const modelId = event.target.dataset.modelId

            if (modelId) {
                $fetch('/api/track/event', {
                    method: 'POST',
                    body: {
                        event_type: 'ar_activation',
                        model_id: modelId
                    }
                }).catch(err => console.error('Auto AR Tracking failed', err))
            }
        }
    })
})
