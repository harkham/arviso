"""
Blender script to convert GLB to USDZ
Usage: blender --background --python convert_to_usdz.py -- input.glb output.usdz
"""

import bpy
import sys
import os

def clear_scene():
    """Remove all objects from the scene"""
    bpy.ops.object.select_all(action='SELECT')
    bpy.ops.object.delete(use_global=False)
    
    # Clear orphan data
    for block in bpy.data.meshes:
        if block.users == 0:
            bpy.data.meshes.remove(block)
    for block in bpy.data.materials:
        if block.users == 0:
            bpy.data.materials.remove(block)

def convert_glb_to_usdz(input_path, output_path):
    """Convert GLB file to USDZ format"""
    try:
        # Clear existing scene
        clear_scene()
        
        # Import GLB
        bpy.ops.import_scene.gltf(filepath=input_path)
        
        # Select all imported objects
        bpy.ops.object.select_all(action='SELECT')
        
        # Export as USD (which can be renamed to USDZ)
        # Note: Blender exports .usdc, we'll handle the .usdz packaging
        usd_path = output_path.replace('.usdz', '.usdc')
        bpy.ops.wm.usd_export(
            filepath=usd_path,
            selected_objects_only=False,
            export_animation=True,
            export_materials=True,
        )
        
        # Rename to .usdz (simple case - for complex assets, would need usdzip)
        if os.path.exists(usd_path):
            os.rename(usd_path, output_path)
            print(f"SUCCESS: Converted {input_path} to {output_path}")
            return True
        else:
            print(f"ERROR: USD export failed")
            return False
            
    except Exception as e:
        print(f"ERROR: {str(e)}")
        return False

if __name__ == "__main__":
    # Get arguments after "--"
    argv = sys.argv
    if "--" in argv:
        argv = argv[argv.index("--") + 1:]
    else:
        argv = []
    
    if len(argv) < 2:
        print("Usage: blender --background --python convert_to_usdz.py -- input.glb output.usdz")
        sys.exit(1)
    
    input_file = argv[0]
    output_file = argv[1]
    
    success = convert_glb_to_usdz(input_file, output_file)
    sys.exit(0 if success else 1)
