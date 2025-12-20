export default defineNuxtRouteMiddleware(async (to, from) => {
    const { token, user, fetchUser } = useAuth()

    if (!token.value) {
        return navigateTo('/login')
    }

    // If token exists but user not loaded, fetch user data
    if (token.value && !user.value) {
        await fetchUser()

        // If fetch failed (invalid token), redirect to login
        if (!user.value) {
            return navigateTo('/login')
        }
    }
})
