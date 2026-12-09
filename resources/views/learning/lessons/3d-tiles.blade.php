<?php
// Topic 12.5: 3D Tiles
$topic_12_5 = <<<'HTML'
<p>
    3D Tiles is an open standard for streaming huge 3D datasets. It splits the scene into a tree of tiles that load only when they are needed.
    A tileset.json file describes a hierarchy: a coarse root tile and children that hold more detail. When you zoom in, the viewer replaces a parent tile with its children.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain how a tileset.json tile tree works</li>
    <li>Define geometric error and screen-space refinement</li>
    <li>List content types stored inside 3D Tiles</li>
</ul>

<h3>Visual Guide: Hierarchical 3D Tile Streaming</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Zoomed Out</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Root tile (coarse overview)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Closer</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Child tiles replace parent</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Zoomed In</div>
        <div style="padding: 6px; background: #fff; flex: 1;">High-detail leaf tiles in view</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 tileset.json</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Defines tree &amp; geometricError</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Zoom Out &rarr; Closer &rarr; Zoom In &rarr; tileset.json
</div>

<h3>Geometric error & Content types</h3>
<ul>
    <li><strong>Geometric error:</strong> Each tile has a geometric error, the error in metres if that tile is shown instead of its children. The viewer compares it with the screen to decide how much detail is needed.</li>
    <li><strong>Content types:</strong> Tiles can hold building meshes, photogrammetry meshes, point clouds or instanced models. Current versions use glTF inside the tiles, and older ones used b3dm, i3dm and pnts.</li>
    <li><strong>Creating tilesets:</strong> Tilesets are made by tools such as Cesium ion, or by exporting from photogrammetry and GIS software. They are added in Cesium as a <code>Cesium3DTileset</code>.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Test a tileset first in a Cesium viewer. Check that its position and height line up with the terrain.</p>
</div>
HTML;

echo $topic_12_5;
?>