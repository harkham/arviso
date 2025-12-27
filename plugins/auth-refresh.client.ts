export default defineNuxtPlugin(async () => {
    const token = useCookie('auth_token');
    const user = useState<any>('auth_user');

    // Only refresh if user has an existing token (is logged in)
    if (!token.value) {
        return;
    }

    try {
        const response = await $fetch<any>('/api/auth/refresh', {
            method: 'POST',
            headers: {
                Authorization: `Bearer ${token.value}`
            }
        });

        if (response && response.access_token) {
            token.value = response.access_token;
        }
    } catch (error: any) {
        // If refresh fails (token completely expired or invalid), logout
        if (error.response?.status === 401) {
            token.value = null;
            user.value = null;
        }
        // For other errors, silently fail - the existing token might still work
    }
});
