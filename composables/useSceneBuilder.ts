import * as THREE from 'three'
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js'
import { GLTFExporter } from 'three/examples/jsm/exporters/GLTFExporter.js'
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js'
import { useSimpleDragControls } from './useSimpleDragControls'

export const useSceneBuilder = () => {
    let scene: THREE.Scene
    let camera: THREE.PerspectiveCamera
    let renderer: THREE.WebGLRenderer
    let orbitControls: OrbitControls
    let dragControls: ReturnType<typeof useSimpleDragControls>
    let canvas: HTMLCanvasElement
    let animationId: number
    let selectionHelper: THREE.BoxHelper | null = null

    const selectedObject = ref<THREE.Object3D | null>(null)
    const activeMode = ref<'translate' | 'rotate' | 'scale'>('translate')
    const isReady = ref(false)

    const init = (canvasElement: HTMLCanvasElement) => {
        if (!canvasElement) {
            console.error('Canvas element is null')
            return
        }

        canvas = canvasElement

        // Scene setup
        scene = new THREE.Scene()
        scene.background = new THREE.Color(0x222222)

        // Grid helper
        const gridHelper = new THREE.GridHelper(10, 10, 0x888888, 0x444444)
        scene.add(gridHelper)

        // Lights
        const ambientLight = new THREE.AmbientLight(0xffffff, 0.6)
        scene.add(ambientLight)
        const directionalLight = new THREE.DirectionalLight(0xffffff, 1)
        directionalLight.position.set(5, 10, 7.5)
        directionalLight.castShadow = true
        scene.add(directionalLight)

        // Camera
        const aspect = canvas.clientWidth / canvas.clientHeight
        camera = new THREE.PerspectiveCamera(75, aspect, 0.1, 1000)
        camera.position.set(3, 3, 5)
        camera.lookAt(0, 0, 0)

        // Renderer
        renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: false })
        renderer.setSize(canvas.clientWidth, canvas.clientHeight)
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2))
        renderer.shadowMap.enabled = true

        // Controls
        orbitControls = new OrbitControls(camera, canvas)
        orbitControls.enableDamping = true
        orbitControls.dampingFactor = 0.05
        orbitControls.target.set(0, 0, 0)
        orbitControls.update()

        // Initialize simple drag controls (our own implementation)
        dragControls = useSimpleDragControls(
            camera,
            canvas,
            () => {
                orbitControls.enabled = false // Disable orbit while dragging
            },
            () => {
                orbitControls.enabled = true // Re-enable orbit after dragging
            }
        )

        console.log('✅ Drag controls initialized')

        // Animation Loop
        const animate = () => {
            animationId = requestAnimationFrame(animate)
            orbitControls.update()

            // Update selection helper if exists
            if (selectionHelper && selectedObject.value) {
                selectionHelper.update()
            }

            renderer.render(scene, camera)
        }
        animate()

        // --- SELECTION LOGIC ---
        const raycaster = new THREE.Raycaster()
        const mouse = new THREE.Vector2()
        let isDragging = false
        let downPos = new THREE.Vector2()

        const onPointerDown = (e: PointerEvent) => {
            isDragging = false
            downPos.set(e.clientX, e.clientY)
        }

        const onPointerMove = (e: PointerEvent) => {
            if (Math.abs(e.clientX - downPos.x) > 5 || Math.abs(e.clientY - downPos.y) > 5) {
                isDragging = true
            }
        }

        const onPointerUp = (event: PointerEvent) => {
            if (isDragging) return
            // No need to check for dragging anymore, our custom controls handle this

            const rect = canvas.getBoundingClientRect()
            mouse.x = ((event.clientX - rect.left) / rect.width) * 2 - 1
            mouse.y = -((event.clientY - rect.top) / rect.height) * 2 + 1

            raycaster.setFromCamera(mouse, camera)

            // Get all intersects
            const intersects = raycaster.intersectObjects(scene.children, true)

            // Filter out grid, lights, and helpers
            const validIntersects = intersects.filter(hit => {
                let obj: THREE.Object3D | null = hit.object
                while (obj) {
                    // Ignore grid, lights, camera, helpers
                    if (obj.type === 'GridHelper' ||
                        obj instanceof THREE.Light ||
                        obj instanceof THREE.Camera ||
                        obj instanceof THREE.BoxHelper ||
                        obj.type === 'LineSegments') {
                        return false
                    }
                    obj = obj.parent
                }
                return true
            })

            if (validIntersects.length > 0) {
                let target = validIntersects[0].object
                // Walk up to find the root model (direct child of scene)
                while (target.parent && target.parent !== scene) {
                    target = target.parent
                }
                attachControl(target)
            } else {
                detachControl()
            }
        }

        canvas.addEventListener('pointerdown', onPointerDown)
        canvas.addEventListener('pointermove', onPointerMove)
        canvas.addEventListener('pointerup', onPointerUp)

        // Keyboard Shortcuts
        window.addEventListener('keydown', onKeyDown)
        window.addEventListener('resize', onWindowResize)

        isReady.value = true
    }

    const onKeyDown = (event: KeyboardEvent) => {
        if (event.key === 'Delete' || event.key === 'Backspace') removeSelected()
        if (event.key === 'Escape') detachControl()
        if (event.key === 't') setTransformMode('translate')
        if (event.key === 'r') setTransformMode('rotate')
        if (event.key === 's') setTransformMode('scale')
    }

    const onWindowResize = () => {
        if (!camera || !renderer || !canvas) return

        const width = canvas.clientWidth
        const height = canvas.clientHeight

        if (width === 0 || height === 0) return

        camera.aspect = width / height
        camera.updateProjectionMatrix()
        renderer.setSize(width, height)
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2))
    }

    const attachControl = (object: THREE.Object3D) => {
        selectedObject.value = object
        dragControls.attach(object)

        // Ensure scale is not zeroed out by accident
        if (object.scale.x === 0) object.scale.set(1, 1, 1)

        // Add visual selection helper (bounding box)
        if (selectionHelper) {
            scene.remove(selectionHelper)
        }
        selectionHelper = new THREE.BoxHelper(object, 0x00ff00) // Green box
        scene.add(selectionHelper)

        console.log('✅ Object selected! Drag to move, use buttons to change mode')
        console.log('  - Object:', object.name || object.type)
        console.log('  - Position:', object.position)
    }

    const detachControl = () => {
        selectedObject.value = null
        dragControls.detach()

        // Remove selection helper
        if (selectionHelper) {
            scene.remove(selectionHelper)
            selectionHelper = null
        }

        console.log('Object deselected')
    }

    const addModel = async (url: string) => {
        if (!scene) {
            throw new Error('Scene not initialized')
        }
        return new Promise((resolve, reject) => {
            const loader = new GLTFLoader()
            loader.load(
                url,
                (gltf) => {
                    const model = gltf.scene
                    // Random position to avoid instant overlap
                    model.position.set(
                        (Math.random() - 0.5) * 4,
                        0,
                        (Math.random() - 0.5) * 4
                    )
                    model.scale.set(1, 1, 1)
                    scene.add(model)
                    attachControl(model)
                    resolve(model)
                },
                undefined,
                (error) => {
                    console.error('Failed to load model:', error)
                    reject(error)
                }
            )
        })
    }

    const removeSelected = () => {
        console.log('🗑️ removeSelected called')

        if (!selectedObject.value) {
            console.warn('⚠️ No object selected to delete')
            return
        }

        const objectToRemove = selectedObject.value

        console.log('🗑️ Deleting object:', objectToRemove.name || objectToRemove.type)
        console.log('  - Scene children before:', scene.children.length)

        // Detach controls first
        dragControls.detach()

        // Remove selection helper
        if (selectionHelper) {
            scene.remove(selectionHelper)
            selectionHelper = null
        }

        // Remove from scene - make sure we remove the root object
        if (objectToRemove.parent === scene) {
            scene.remove(objectToRemove)
            console.log('✅ Removed directly from scene')
        } else {
            console.warn('⚠️ Object not direct child of scene, parent:', objectToRemove.parent?.type)
            // Try removing from parent
            if (objectToRemove.parent) {
                objectToRemove.parent.remove(objectToRemove)
            }
        }

        console.log('  - Scene children after:', scene.children.length)

        // Dispose geometries/materials to avoid memory leaks
        objectToRemove.traverse((child) => {
            if (child instanceof THREE.Mesh) {
                if (child.geometry) child.geometry.dispose()
                if (child.material) {
                    if (Array.isArray(child.material)) {
                        child.material.forEach(mat => mat.dispose())
                    } else {
                        child.material.dispose()
                    }
                }
            }
        })

        selectedObject.value = null
        console.log('✅ Object deleted successfully')
    }

    const setTransformMode = (mode: 'translate' | 'rotate' | 'scale') => {
        activeMode.value = mode
        dragControls.setMode(mode)
        console.log('🔧 Transform mode changed to:', mode)
    }

    const exportScene = async (): Promise<Blob> => {
        return new Promise((resolve, reject) => {
            const exporter = new GLTFExporter()
            const objectsToExport = scene.children.filter(child =>
                child.type !== 'GridHelper' &&
                !(child instanceof THREE.Camera) &&
                !(child instanceof THREE.Light) &&
                !(child instanceof THREE.BoxHelper)
            )

            exporter.parse(
                objectsToExport,
                (gltf) => {
                    if (gltf instanceof ArrayBuffer) {
                        resolve(new Blob([gltf], { type: 'model/gltf-binary' }))
                    } else {
                        reject('Export was not binary')
                    }
                },
                (error) => reject(error),
                { binary: true }
            )
        })
    }

    const cleanup = () => {
        // Stop animation loop
        if (animationId) {
            cancelAnimationFrame(animationId)
        }

        // Remove event listeners
        if (canvas) {
            canvas.removeEventListener('pointerdown', () => {})
            canvas.removeEventListener('pointermove', () => {})
            canvas.removeEventListener('pointerup', () => {})
        }
        window.removeEventListener('keydown', onKeyDown)
        window.removeEventListener('resize', onWindowResize)

        // Dispose all objects in scene
        if (scene) {
            scene.traverse((object) => {
                if (object instanceof THREE.Mesh) {
                    if (object.geometry) object.geometry.dispose()
                    if (object.material) {
                        if (Array.isArray(object.material)) {
                            object.material.forEach(mat => mat.dispose())
                        } else {
                            object.material.dispose()
                        }
                    }
                }
            })
        }

        // Dispose renderer
        if (renderer) {
            renderer.dispose()
        }

        // Dispose controls
        if (dragControls) {
            dragControls.cleanup()
        }
        if (orbitControls && typeof orbitControls.dispose === 'function') {
            orbitControls.dispose()
        }

        isReady.value = false
    }

    return {
        init,
        addModel,
        removeSelected,
        setTransformMode,
        exportScene,
        cleanup,
        selectedObject,
        activeMode,
        isReady
    }
}
