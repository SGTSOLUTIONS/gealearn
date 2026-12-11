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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Include Cesium JS &amp; CSS</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Create a Viewer container</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Set camera destination</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Load 3D Tiles or Entities</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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