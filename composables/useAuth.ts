
export const useAuth = () => {
    const token = useCookie('auth_token', {
        maxAge: 60 * 60 * 24 * 7 // 7 days
    })
    const user = useState<any>('auth_user', () => null)

    const login = async (credentials: any) => {
        try {
            const result = await $fetch<any>('/api/auth/login', {
                method: 'POST',
                body: credentials
            })

            token.value = result.access_token

            // Fetch user data immediately
            const userSuccess = await fetchUser()

            if (!userSuccess) {
                // If fetching user fails, we should consider login failed (or at least partial)
                // But for now, let's just return false so the UI shows an error
                token.value = null // Clear token
                return false
            }

            return true
        } catch (e) {
            console.error('Login failed', e)
            return false
        }
    }

    const fetchUser = async () => {
        if (!token.value) return false

        try {
            // usage of useApi handles the Bearer token and refresh logic automatically
            const data = await useApi<any>('/api/auth/me')

            user.value = data
            return true
        } catch (e) {
            console.error('Fetch user failed', e)
            user.value = null
            token.value = null
            return false
        }
    }

    const logout = () => {
        token.value = null
        user.value = null
        navigateTo('/login')
    }

    return {
        token,
        user,
        login,
        fetchUser,
        logout
    }
}

