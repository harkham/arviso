import * as THREE from 'three'

export const useSimpleDragControls = (
    camera: THREE.Camera,
    canvas: HTMLCanvasElement,
    onDragStart: () => void,
    onDragEnd: () => void
) => {
    let targetObject: THREE.Object3D | null = null
    let isDragging = false
    let mode: 'translate' | 'rotate' | 'scale' = 'translate'

    const plane = new THREE.Plane()
    const raycaster = new THREE.Raycaster()
    const mouse = new THREE.Vector2()
    const intersection = new THREE.Vector3()
    const offset = new THREE.Vector3()
    const startPosition = new THREE.Vector3()
    const startRotation = new THREE.Euler()
    const startScale = new THREE.Vector3()
    const startMouse = new THREE.Vector2()

    const getMousePosition = (event: PointerEvent) => {
        const rect = canvas.getBoundingClientRect()
        mouse.x = ((event.clientX - rect.left) / rect.width) * 2 - 1
        mouse.y = -((event.clientY - rect.top) / rect.height) * 2 + 1
    }

    const onPointerDown = (event: PointerEvent) => {
        if (!targetObject) return

        getMousePosition(event)
        startMouse.copy(mouse)

        raycaster.setFromCamera(mouse, camera)

        // Set plane normal to camera direction
        const normal = new THREE.Vector3(0, 0, 1).applyQuaternion(camera.quaternion)
        plane.setFromNormalAndCoplanarPoint(normal, targetObject.position)

        if (raycaster.ray.intersectPlane(plane, intersection)) {
            offset.copy(intersection).sub(targetObject.position)
            startPosition.copy(targetObject.position)
            startRotation.copy(targetObject.rotation)
            startScale.copy(targetObject.scale)
            isDragging = true
            onDragStart()
        }
    }

    const onPointerMove = (event: PointerEvent) => {
        if (!isDragging || !targetObject) return

        getMousePosition(event)
        raycaster.setFromCamera(mouse, camera)

        if (mode === 'translate') {
            if (raycaster.ray.intersectPlane(plane, intersection)) {
                targetObject.position.copy(intersection.sub(offset))
            }
        } else if (mode === 'rotate') {
            const deltaX = mouse.x - startMouse.x
            const deltaY = mouse.y - startMouse.y
            targetObject.rotation.y = startRotation.y + deltaX * Math.PI
            targetObject.rotation.x = startRotation.x + deltaY * Math.PI
        } else if (mode === 'scale') {
            const delta = mouse.y - startMouse.y
            const scaleFactor = 1 + delta * 2
            const newScale = Math.max(0.1, startScale.x * scaleFactor)
            targetObject.scale.set(newScale, newScale, newScale)
        }
    }

    const onPointerUp = () => {
        if (isDragging) {
            isDragging = false
            onDragEnd()
        }
    }

    canvas.addEventListener('pointerdown', onPointerDown)
    canvas.addEventListener('pointermove', onPointerMove)
    canvas.addEventListener('pointerup', onPointerUp)
    canvas.addEventListener('pointerleave', onPointerUp)

    return {
        attach: (object: THREE.Object3D) => {
            targetObject = object
        },
        detach: () => {
            targetObject = null
            isDragging = false
        },
        setMode: (newMode: 'translate' | 'rotate' | 'scale') => {
            mode = newMode
        },
        cleanup: () => {
            canvas.removeEventListener('pointerdown', onPointerDown)
            canvas.removeEventListener('pointermove', onPointerMove)
            canvas.removeEventListener('pointerup', onPointerUp)
            canvas.removeEventListener('pointerleave', onPointerUp)
        }
    }
}
