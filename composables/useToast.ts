// Toast notification composable
export const useToast = () => {
    const toasts = useState<Array<{
        id: number
        message: string
        type: 'success' | 'error' | 'info' | 'warning'
    }>>('toasts', () => [])

    const show = (message: string, type: 'success' | 'error' | 'info' | 'warning' = 'info', duration = 3000) => {
        const id = Date.now()
        toasts.value.push({ id, message, type })

        setTimeout(() => {
            toasts.value = toasts.value.filter(t => t.id !== id)
        }, duration)
    }

    const success = (message: string) => show(message, 'success')
    const error = (message: string) => show(message, 'error')
    const info = (message: string) => show(message, 'info')
    const warning = (message: string) => show(message, 'warning')

    return {
        toasts,
        show,
        success,
        error,
        info,
        warning
    }
}
