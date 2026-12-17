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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 3D Tiles</div>
        <div class="gx-body">Stream only what is visible</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 LOD</div>
        <div class="gx-body">Less detail when zoomed out</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Textures</div>
        <div class="gx-body">Compress images (KTX2 / WebP)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Geometry</div>
        <div class="gx-body">Simplify mesh (Draco compression)</div>
    </div>
</div>
<div class="gx-caption">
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