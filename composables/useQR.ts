import QRCode from 'qrcode'

export const useQR = () => {
    const generateQR = async (url: string, options = {}): Promise<string> => {
        try {
            return await QRCode.toDataURL(url, {
                width: 300,
                margin: 2,
                color: {
                    dark: '#1a1a2e',
                    light: '#ffffff'
                },
                ...options
            })
        } catch (error) {
            console.error('QR generation failed:', error)
            throw error
        }
    }

    const downloadQR = async (url: string, filename: string) => {
        const dataUrl = await generateQR(url, { width: 600 })

        const link = document.createElement('a')
        link.href = dataUrl
        link.download = `${filename}.png`
        document.body.appendChild(link)
        link.click()
        document.body.removeChild(link)
    }

    return {
        generateQR,
        downloadQR
    }
}
