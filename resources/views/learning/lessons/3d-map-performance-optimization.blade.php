<?php
// Topic 12.16: 3D Map Performance Optimization
$topic_12_16 = <<<'HTML'
<p>
    3D map performance optimization ensures smooth frame rates by managing memory, reducing polygon counts, and optimizing data loading.
    A 3D scene can easily overwhelm a browser with too many objects, high-resolution textures, or unoptimized formats.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Use 3D Tiles and Level of Detail (LOD)</li>
    <li>Optimize models and textures</li>
    <li>Manage memory and frame rate</li>
</ul>

<h3>Visual Guide: Optimization Strategy</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 3D Tiles</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Stream only what is visible</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 LOD</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Less detail when zoomed out</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Textures</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Compress images (KTX2 / WebP)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Geometry</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Simplify mesh (Draco compression)</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    3D Tiles &rarr; LOD &rarr; Textures &rarr; Geometry
</div>

<h3>Key Optimization Techniques</h3>
<ul>
    <li><strong>Data streaming:</strong> Always use 3D Tiles for large areas. Set the <code>maximumScreenSpaceError</code> higher to reduce detail and save memory, or lower it for higher quality.</li>
    <li><strong>Model optimization:</strong> Convert heavy models (OBJ/FBX) to glTF/GLB and apply Draco compression to reduce file size by up to 90%. Compress textures using WebP or KTX2.</li>
    <li><strong>Entities vs Primitives:</strong> Use Primitives instead of Entities if you need to draw thousands of points or lines, as they have much less overhead.</li>
    <li><strong>Memory management:</strong> In Cesium, remove entities or tilesets from the scene when they are no longer needed to free up WebGL memory.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Monitor the frame rate using browser developer tools. If it drops below 30 FPS, reduce the number of active layers or increase the screen space error tolerance.</p>
</div>
HTML;

echo $topic_12_16;
?>