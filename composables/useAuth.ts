
export const useAuth = () => {
    const token = useCookie('auth_token')
    const user = useState('auth_user', () => null)

    const login = async (credentials: any) => {
        try {
            const { data, error } = await useFetch('http://localhost:8000/api/auth/login', {
                method: 'POST',
                body: credentials
            })

            if (error.value) throw error.value

            const result = data.value as any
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
            const { data, error } = await useFetch('http://localhost:8000/api/auth/me', {
                headers: {
                    Authorization: `Bearer ${token.value}`
                }
            })

            if (error.value) throw error.value

            user.value = data.value
        } catch (e) {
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
