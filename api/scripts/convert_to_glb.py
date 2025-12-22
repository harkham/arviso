"""
Blender script to convert USDZ to GLB
Usage: blender --background --python convert_to_glb.py -- input.usdz output.glb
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

def convert_usdz_to_glb(input_path, output_path):
    """Convert USDZ file to GLB format"""
    try:
        # Clear existing scene
        clear_scene()
        
        # Import USD/USDZ
        bpy.ops.wm.usd_import(filepath=input_path)
        
        # Select all imported objects
        bpy.ops.object.select_all(action='SELECT')
        
        # Export as GLB
        bpy.ops.export_scene.gltf(
            filepath=output_path,
            export_format='GLB',
            use_selection=False,
            export_animations=True,
            export_materials='EXPORT',
        )
        
        if os.path.exists(output_path):
            print(f"SUCCESS: Converted {input_path} to {output_path}")
            return True
        else:
            print(f"ERROR: GLB export failed")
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
        print("Usage: blender --background --python convert_to_glb.py -- input.usdz output.glb")
        sys.exit(1)
    
    input_file = argv[0]
    output_file = argv[1]
    
    success = convert_usdz_to_glb(input_file, output_file)
    sys.exit(0 if success else 1)
