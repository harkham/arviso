export const useTracking = () => {
    // Track a model view (Product View)
    const trackView = async (modelId: number) => {
        try {
            await useApi(`/api/track/${modelId}`, { method: 'POST' });
        } catch (e) {
            console.error('Failed to track view', e);
        }
    };

    // Track a generic event (e.g. AR Activation)
    const trackEvent = async (eventType: string, modelId: number | null = null, metadata: any = null) => {
        try {
            await useApi('/api/track/event', {
                method: 'POST',
                body: {
                    event_type: eventType,
                    model_id: modelId,
                    metadata: metadata
                }
            });
        } catch (e) {
            console.error(`Failed to track ${eventType}`, e);
        }
    };

    // Track Showroom Visit (Billing Logic)
    // Linked to ownerId because specific model might not be involved yet (e.g. entering the list)
    const trackShowroomVisit = async (ownerId: number) => {
        try {
            await useApi('/api/track/event', {
                method: 'POST',
                body: {
                    event_type: 'showroom_visit',
                    owner_id: ownerId
                }
            });
        } catch (e) {
            console.error('Failed to track showroom visit', e);
        }
    };

    return {
        trackView,
        trackEvent,
        trackShowroomVisit
    };
};
