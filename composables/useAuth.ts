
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
            await fetchUser()

            return true
        } catch (e) {
            console.error('Login failed', e)
            return false
        }
    }

    const fetchUser = async () => {
        if (!token.value) return

        try {
            const data = await $fetch<any>('/api/auth/me', {
                headers: {
                    Authorization: `Bearer ${token.value}`
                }
            })

            user.value = data
        } catch (e) {
            console.error('Fetch user failed', e)
            user.value = null
            token.value = null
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

