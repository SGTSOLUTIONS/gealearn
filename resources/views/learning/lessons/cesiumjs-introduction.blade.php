<?php
// Topic 10.12: CesiumJS Introduction
$topic_10_12 = <<<'HTML'
<p>CesiumJS is a JavaScript library for 3D globes and maps, with terrain, buildings and time-based data.</p>

<h3>Learning goals</h3>
<ul>
    <li>Create a Cesium viewer</li>
    <li>Move the camera</li>
    <li>Explain 3D Tiles and tokens</li>
</ul>



<h3>Core Cesium parts</h3>
<p>Cesium replaces the flat map with a globe, and its main parts handle the widget, the view, the ground and large 3D datasets.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Viewer</div>
        <div class="gx-body">
            <p>The 3D globe widget.</p>
        </div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Camera</div>
        <div class="gx-body">
            <p>flyTo, lookAt.</p>
        </div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Terrain</div>
        <div class="gx-body">
            <p>Real elevation.</p>
        </div>
    </div>
    <div class="gx-card gx-c4">
        <div class="gx-head">3D Tiles</div>
        <div class="gx-body">
            <p>Buildings, point clouds.</p>
        </div>
    </div>
</div>
<h3>A Cesium globe</h3>
<p>The Viewer widget gives a ready-made 3D globe, and the camera can fly to any position given as longitude, latitude and height.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">cesium_map.js</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.5; color:#f1f5f9;"><code>Cesium.Ion.defaultAccessToken = 'TOKEN';
const viewer = new Cesium.Viewer('cesiumContainer');
viewer.camera.flyTo({
  destination: Cesium.Cartesian3.fromDegrees(80.27, 13.08, 5000)
});</code></pre>
</div>

<h3>Tokens and positions</h3>
<p>Cesium works in longitude, latitude and height in metres, and some of its data services, such as terrain from Cesium ion, need a free access token.</p>
<ul>
    <li>3D Tiles is a streaming format for large 3D datasets such as cities and point clouds.</li>
    <li>Cesium ion data and terrain need a free access token; your own data does not.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Cesium uses lon, lat, height in metres: the same order as GeoJSON.</p>
</div>
HTML;
echo $topic_10_12;
?>