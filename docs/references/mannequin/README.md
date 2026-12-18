# Mannequin render references

The files in this directory were supplied as TiWar mannequin-renderer responses:

- `griffin-bg5.w` — JPEG image data, 240×320 pixels; requested with `bg=5`.
- `phoenix-bg6.w` — JPEG image data, 240×320 pixels; requested with `bg=6`.

Despite the `.w` filename extension, both files have the JPEG/JFIF signature and can be decoded as JPEG data. The extension is retained to preserve the original downloaded filenames.

## Important implementation note

These are complete mannequin render outputs, not clean background-only layers. Do not load them as `images/maneken/{gender}/bg/{mode}.png` scene plates and do not overlay equipment on top of them: doing so can duplicate the character or equipment.

The `bg` query parameter selects a renderer mode. To implement the mode correctly, the renderer must reproduce the background composition separately from the complete character render, or use an authorized, clean background asset. These two files are useful as visual references for the final appearance of modes 5 and 6 only.

No live renderer behavior or asset extraction is implied by storing these reference files.
