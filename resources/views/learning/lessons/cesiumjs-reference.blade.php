<?php
// Topic 15.14: CesiumJS Reference
$topic_15_14 = <<<'HTML'
<p>
    CesiumJS is an open-source JavaScript library for creating high-performance 3D globes and maps.
    It is designed for visualizing massive 3D datasets, including terrain, 3D Tiles, and dynamic entities.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Set up a Cesium Viewer and load global terrain</li>
    <li>Add 3D models and geometry entities</li>
    <li>Manage camera views and animations</li>
</ul>

<h3>Visual Guide: Setting up CesiumJS</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Include Cesium JS &amp; CSS</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Create a Viewer container</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Set camera destination</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Load 3D Tiles or Entities</div>
    </div>
</div>
<div class="gx-caption">
    Import &rarr; Viewer &rarr; Camera &rarr; Data
</div>

<h3>Viewer and Scene</h3>
<ul>
    <li><strong>Viewer:</strong> The main widget (<code>new Cesium.Viewer('container')</code>) that wraps the Scene, Canvas, and default UI widgets.</li>
    <li><strong>Imagery and Terrain:</strong> Configure with <code>Cesium.createWorldTerrain()</code> or custom providers. Imagery is added via <code>viewer.imageryLayers.addImageryProvider()</code>.</li>
    <li><strong>Camera:</strong> Control the view using <code>viewer.camera.flyTo()</code> or <code>setView()</code> with <code>Cesium.Cartesian3.fromDegrees()</code> coordinates.</li>
</ul>

<h3>Entities and 3D Tiles</h3>
<ul>
    <li><strong>Entities:</strong> High-level API for adding points, polygons, polylines, and models (glTF/GLB) directly to the scene.</li>
    <li><strong>3D Tiles:</strong> Add massive datasets using <code>viewer.scene.primitives.add(new Cesium.Cesium3DTileset({url: 'tileset.json'}))</code>.</li>
    <li><strong>Styling:</strong> Apply <code>Cesium3DTileStyle</code> to color features based on attribute data dynamically.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Disable unnecessary widgets (like the base layer picker or timeline) in the Viewer constructor to improve performance and clean up the UI.</p>
</div>
HTML;

echo $topic_15_14;
?>