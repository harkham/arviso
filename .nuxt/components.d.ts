
import type { DefineComponent, SlotsType } from 'vue'
type IslandComponent<T> = DefineComponent<{}, {refresh: () => Promise<void>}, {}, {}, {}, {}, {}, {}, {}, {}, {}, {}, SlotsType<{ fallback: { error: unknown } }>> & T

type HydrationStrategies = {
  hydrateOnVisible?: IntersectionObserverInit | true
  hydrateOnIdle?: number | true
  hydrateOnInteraction?: keyof HTMLElementEventMap | Array<keyof HTMLElementEventMap> | true
  hydrateOnMediaQuery?: string
  hydrateAfter?: number
  hydrateWhen?: boolean
  hydrateNever?: true
}
type LazyComponent<T> = DefineComponent<HydrationStrategies, {}, {}, {}, {}, {}, {}, { hydrated: () => void }> & T


export const AppFooter: typeof import("../components/AppFooter.vue").default
export const AppHeader: typeof import("../components/AppHeader.vue").default
export const ModelViewer: typeof import("../components/ModelViewer.vue").default
export const QRModal: typeof import("../components/QRModal.vue").default
export const ToastNotifications: typeof import("../components/ToastNotifications.vue").default
export const DashboardModels: typeof import("../components/dashboard/DashboardModels.vue").default
export const DashboardSettings: typeof import("../components/dashboard/DashboardSettings.vue").default
export const DashboardStats: typeof import("../components/dashboard/DashboardStats.vue").default
export const DashboardModelEditModal: typeof import("../components/dashboard/ModelEditModal.vue").default
export const IconsIconAR: typeof import("../components/icons/IconAR.vue").default
export const ShowroomCarousel: typeof import("../components/showroom/ShowroomCarousel.vue").default
export const ShowroomGrid: typeof import("../components/showroom/ShowroomGrid.vue").default
export const ShowroomHero: typeof import("../components/showroom/ShowroomHero.vue").default
export const ShowroomImmersive: typeof import("../components/showroom/ShowroomImmersive.vue").default
export const ShowroomInsta: typeof import("../components/showroom/ShowroomInsta.vue").default
export const ShowroomList: typeof import("../components/showroom/ShowroomList.vue").default
export const ShowroomStory: typeof import("../components/showroom/ShowroomStory.vue").default
export const ShowroomTechnical: typeof import("../components/showroom/ShowroomTechnical.vue").default
export const NuxtWelcome: typeof import("../node_modules/nuxt/dist/app/components/welcome.vue").default
export const NuxtLayout: typeof import("../node_modules/nuxt/dist/app/components/nuxt-layout").default
export const NuxtErrorBoundary: typeof import("../node_modules/nuxt/dist/app/components/nuxt-error-boundary.vue").default
export const ClientOnly: typeof import("../node_modules/nuxt/dist/app/components/client-only").default
export const DevOnly: typeof import("../node_modules/nuxt/dist/app/components/dev-only").default
export const ServerPlaceholder: typeof import("../node_modules/nuxt/dist/app/components/server-placeholder").default
export const NuxtLink: typeof import("../node_modules/nuxt/dist/app/components/nuxt-link").default
export const NuxtLoadingIndicator: typeof import("../node_modules/nuxt/dist/app/components/nuxt-loading-indicator").default
export const NuxtTime: typeof import("../node_modules/nuxt/dist/app/components/nuxt-time.vue").default
export const NuxtRouteAnnouncer: typeof import("../node_modules/nuxt/dist/app/components/nuxt-route-announcer").default
export const NuxtImg: typeof import("../node_modules/nuxt/dist/app/components/nuxt-stubs").NuxtImg
export const NuxtPicture: typeof import("../node_modules/nuxt/dist/app/components/nuxt-stubs").NuxtPicture
export const NuxtLinkLocale: typeof import("../node_modules/@nuxtjs/i18n/dist/runtime/components/NuxtLinkLocale").default
export const SwitchLocalePathLink: typeof import("../node_modules/@nuxtjs/i18n/dist/runtime/components/SwitchLocalePathLink").default
export const NuxtPage: typeof import("../node_modules/nuxt/dist/pages/runtime/page").default
export const NoScript: typeof import("../node_modules/nuxt/dist/head/runtime/components").NoScript
export const Link: typeof import("../node_modules/nuxt/dist/head/runtime/components").Link
export const Base: typeof import("../node_modules/nuxt/dist/head/runtime/components").Base
export const Title: typeof import("../node_modules/nuxt/dist/head/runtime/components").Title
export const Meta: typeof import("../node_modules/nuxt/dist/head/runtime/components").Meta
export const Style: typeof import("../node_modules/nuxt/dist/head/runtime/components").Style
export const Head: typeof import("../node_modules/nuxt/dist/head/runtime/components").Head
export const Html: typeof import("../node_modules/nuxt/dist/head/runtime/components").Html
export const Body: typeof import("../node_modules/nuxt/dist/head/runtime/components").Body
export const NuxtIsland: typeof import("../node_modules/nuxt/dist/app/components/nuxt-island").default
export const LazyAppFooter: LazyComponent<typeof import("../components/AppFooter.vue").default>
export const LazyAppHeader: LazyComponent<typeof import("../components/AppHeader.vue").default>
export const LazyModelViewer: LazyComponent<typeof import("../components/ModelViewer.vue").default>
export const LazyQRModal: LazyComponent<typeof import("../components/QRModal.vue").default>
export const LazyToastNotifications: LazyComponent<typeof import("../components/ToastNotifications.vue").default>
export const LazyDashboardModels: LazyComponent<typeof import("../components/dashboard/DashboardModels.vue").default>
export const LazyDashboardSettings: LazyComponent<typeof import("../components/dashboard/DashboardSettings.vue").default>
export const LazyDashboardStats: LazyComponent<typeof import("../components/dashboard/DashboardStats.vue").default>
export const LazyDashboardModelEditModal: LazyComponent<typeof import("../components/dashboard/ModelEditModal.vue").default>
export const LazyIconsIconAR: LazyComponent<typeof import("../components/icons/IconAR.vue").default>
export const LazyShowroomCarousel: LazyComponent<typeof import("../components/showroom/ShowroomCarousel.vue").default>
export const LazyShowroomGrid: LazyComponent<typeof import("../components/showroom/ShowroomGrid.vue").default>
export const LazyShowroomHero: LazyComponent<typeof import("../components/showroom/ShowroomHero.vue").default>
export const LazyShowroomImmersive: LazyComponent<typeof import("../components/showroom/ShowroomImmersive.vue").default>
export const LazyShowroomInsta: LazyComponent<typeof import("../components/showroom/ShowroomInsta.vue").default>
export const LazyShowroomList: LazyComponent<typeof import("../components/showroom/ShowroomList.vue").default>
export const LazyShowroomStory: LazyComponent<typeof import("../components/showroom/ShowroomStory.vue").default>
export const LazyShowroomTechnical: LazyComponent<typeof import("../components/showroom/ShowroomTechnical.vue").default>
export const LazyNuxtWelcome: LazyComponent<typeof import("../node_modules/nuxt/dist/app/components/welcome.vue").default>
export const LazyNuxtLayout: LazyComponent<typeof import("../node_modules/nuxt/dist/app/components/nuxt-layout").default>
export const LazyNuxtErrorBoundary: LazyComponent<typeof import("../node_modules/nuxt/dist/app/components/nuxt-error-boundary.vue").default>
export const LazyClientOnly: LazyComponent<typeof import("../node_modules/nuxt/dist/app/components/client-only").default>
export const LazyDevOnly: LazyComponent<typeof import("../node_modules/nuxt/dist/app/components/dev-only").default>
export const LazyServerPlaceholder: LazyComponent<typeof import("../node_modules/nuxt/dist/app/components/server-placeholder").default>
export const LazyNuxtLink: LazyComponent<typeof import("../node_modules/nuxt/dist/app/components/nuxt-link").default>
export const LazyNuxtLoadingIndicator: LazyComponent<typeof import("../node_modules/nuxt/dist/app/components/nuxt-loading-indicator").default>
export const LazyNuxtTime: LazyComponent<typeof import("../node_modules/nuxt/dist/app/components/nuxt-time.vue").default>
export const LazyNuxtRouteAnnouncer: LazyComponent<typeof import("../node_modules/nuxt/dist/app/components/nuxt-route-announcer").default>
export const LazyNuxtImg: LazyComponent<typeof import("../node_modules/nuxt/dist/app/components/nuxt-stubs").NuxtImg>
export const LazyNuxtPicture: LazyComponent<typeof import("../node_modules/nuxt/dist/app/components/nuxt-stubs").NuxtPicture>
export const LazyNuxtLinkLocale: LazyComponent<typeof import("../node_modules/@nuxtjs/i18n/dist/runtime/components/NuxtLinkLocale").default>
export const LazySwitchLocalePathLink: LazyComponent<typeof import("../node_modules/@nuxtjs/i18n/dist/runtime/components/SwitchLocalePathLink").default>
export const LazyNuxtPage: LazyComponent<typeof import("../node_modules/nuxt/dist/pages/runtime/page").default>
export const LazyNoScript: LazyComponent<typeof import("../node_modules/nuxt/dist/head/runtime/components").NoScript>
export const LazyLink: LazyComponent<typeof import("../node_modules/nuxt/dist/head/runtime/components").Link>
export const LazyBase: LazyComponent<typeof import("../node_modules/nuxt/dist/head/runtime/components").Base>
export const LazyTitle: LazyComponent<typeof import("../node_modules/nuxt/dist/head/runtime/components").Title>
export const LazyMeta: LazyComponent<typeof import("../node_modules/nuxt/dist/head/runtime/components").Meta>
export const LazyStyle: LazyComponent<typeof import("../node_modules/nuxt/dist/head/runtime/components").Style>
export const LazyHead: LazyComponent<typeof import("../node_modules/nuxt/dist/head/runtime/components").Head>
export const LazyHtml: LazyComponent<typeof import("../node_modules/nuxt/dist/head/runtime/components").Html>
export const LazyBody: LazyComponent<typeof import("../node_modules/nuxt/dist/head/runtime/components").Body>
export const LazyNuxtIsland: LazyComponent<typeof import("../node_modules/nuxt/dist/app/components/nuxt-island").default>

export const componentNames: string[]
