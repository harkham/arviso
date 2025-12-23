export const useApi = async <T>(request: any, opts: any = {}) => {
    const token = useCookie('auth_token');

    // Helper to logout and redirect
    const handleAuthError = () => {
        token.value = null;
        navigateTo('/login');
    };

    const customFetch = $fetch.create({
        baseURL: opts.baseURL || '',
        onRequest({ options }) {
            if (token.value) {
                // @ts-ignore
                options.headers = {
                    ...(options.headers || {}),
                    Authorization: `Bearer ${token.value}`
                };
            }
        }
    });

    try {
        return await customFetch<T>(request, opts);
    } catch (error: any) {
        // Check for 401
        // toString check helps if request is an object (URL)
        const requestUrl = typeof request === 'string' ? request : request.toString();

        if (error.response?.status === 401 && !requestUrl.includes('/auth/refresh')) {
            try {
                // Attempt refresh
                const refreshResponse = await $fetch<any>('/api/auth/refresh', {
                    method: 'POST',
                    headers: {
                        Authorization: `Bearer ${token.value}`
                    }
                });

                if (refreshResponse && refreshResponse.access_token) {
                    token.value = refreshResponse.access_token;

                    // Retry original request
                    const newOpts = {
                        ...opts,
                        headers: {
                            ...(opts.headers || {}),
                            Authorization: `Bearer ${token.value}`
                        }
                    };
                    // We use global $fetch for retry to avoid double-wrapping context issues,
                    // but we could use customFetch too. Using global $fetch is safer for a clean retry.
                    return await $fetch<T>(request, newOpts);
                }
            } catch (refreshErr) {
                // Refresh failed or returned 401 too
                handleAuthError();
                throw refreshErr;
            }
        }

        // If not 401 or refresh failed/not applicable, rethrow
        throw error;
    }
};
