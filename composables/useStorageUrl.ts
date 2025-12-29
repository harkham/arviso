/**
 * Composable to generate storage URLs
 * Handles both local storage (/storage/...) and cloud storage (full URLs)
 */
export const useStorageUrl = () => {
    /**
     * Get the URL for a file path
     * If the path is already a full URL (http/https), return as-is
     * If there's a file_url property, use it (for cloud storage)
     * Otherwise, prepend /storage/ for local storage
     */
    const getFileUrl = (pathOrObject: string | { file_path?: string; file_url?: string } | null | undefined): string | null => {
        if (!pathOrObject) return null

        // If it's an object with file_url (from API), use that
        if (typeof pathOrObject === 'object') {
            if (pathOrObject.file_url) {
                return pathOrObject.file_url
            }
            if (pathOrObject.file_path) {
                return getFileUrl(pathOrObject.file_path)
            }
            return null
        }

        // If it's already a full URL, return as-is
        if (pathOrObject.startsWith('http://') || pathOrObject.startsWith('https://')) {
            return pathOrObject
        }

        // Local storage fallback
        return `/storage/${pathOrObject}`
    }

    /**
     * Get model GLB URL
     */
    const getModelUrl = (model: { file_path?: string; file_url?: string } | null | undefined): string | null => {
        if (!model) return null
        return model.file_url || getFileUrl(model.file_path)
    }

    /**
     * Get model USDZ URL
     */
    const getUsdzUrl = (model: { usdz_path?: string; usdz_url?: string } | null | undefined): string | null => {
        if (!model) return null
        return model.usdz_url || getFileUrl(model.usdz_path)
    }

    /**
     * Get image URL (for model images, logos, banners)
     */
    const getImageUrl = (image: { file_path?: string; url?: string } | string | null | undefined): string | null => {
        if (!image) return null

        if (typeof image === 'string') {
            return getFileUrl(image)
        }

        return image.url || getFileUrl(image.file_path)
    }

    /**
     * Get thumbnail URL for a model
     */
    const getThumbnailUrl = (model: { images?: Array<{ file_path?: string; url?: string; is_thumbnail?: boolean }> } | null | undefined): string | null => {
        if (!model?.images?.length) return null

        const thumbnail = model.images.find((i: any) => i.is_thumbnail) || model.images[0]
        return getImageUrl(thumbnail)
    }

    return {
        getFileUrl,
        getModelUrl,
        getUsdzUrl,
        getImageUrl,
        getThumbnailUrl
    }
}
