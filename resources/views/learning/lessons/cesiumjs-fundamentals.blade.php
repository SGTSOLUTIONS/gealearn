<?php
// Topic 12.6: CesiumJS Fundamentals
$topic_12_6 = <<<'HTML'
<p>
    CesiumJS is an open-source JavaScript library that shows 3D globes and maps in a web browser, with terrain, imagery, models and 3D Tiles.
    The Viewer is the main widget. One line of code creates a globe in a web page. It contains the Scene, which holds the globe, camera and all the objects you add.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Initialise a Cesium Viewer with terrain</li>
    <li>Control the camera with flyTo, setView and lookAt</li>
    <li>Distinguish Entities from Primitives and 3D Tiles</li>
</ul>

<h3>Visual Guide: CesiumJS Viewer Architecture</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Viewer &amp; Scene</div>
        <div class="gx-body">Main widget container</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Camera</div>
        <div class="gx-body">flyTo, setView, lookAt</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Globe</div>
        <div class="gx-body">Imagery + terrain mesh</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Entities &amp; Tiles</div>
        <div class="gx-body">Points, models, 3D Tiles</div>
    </div>
</div>
<div class="gx-caption">
    Viewer &rarr; Camera &rarr; Globe &rarr; Entities
</div>

<h3>JavaScript</h3>
<div style="margin: 15px 0; padding: 10px 14px; background: #282A35; color: #fff; border-radius: 4px; font-family: monospace; font-size: 13px; overflow-x:auto;">
    const viewer = new Cesium.Viewer('cesiumContainer', {<br>
    &nbsp;&nbsp;terrain: Cesium.Terrain.fromWorldTerrain()<br>
    });<br><br>
    viewer.camera.flyTo({<br>
    &nbsp;&nbsp;destination: Cesium.Cartesian3.fromDegrees(80.27, 13.08, 1500)<br>
    });
</div>

<h3>Camera control & Adding content</h3>
<ul>
    <li><strong>Camera:</strong> The camera moves with <code>flyTo</code> for animated trips, <code>setView</code> for jumps and <code>lookAt</code> to circle a target. Positions use <code>Cartesian3.fromDegrees(longitude, latitude, height)</code>.</li>
    <li><strong>Content:</strong> Entities are the easy way to add points, lines, polygons and models. Primitives and 3D Tiles are lower level and faster for large amounts of data.</li>
    <li><strong>Getting started:</strong> Include the CesiumJS files, create a div for the viewer and set a Cesium ion access token. Terrain and imagery come from ion by default, or from your own servers.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Keep your access token out of public code. Use tokens restricted to your website address.</p>
</div>
HTML;

echo $topic_12_6;
?>