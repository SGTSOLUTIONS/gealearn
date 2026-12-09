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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Viewer &amp; Scene</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Main widget container</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Camera</div>
        <div style="padding: 6px; background: #fff; flex: 1;">flyTo, setView, lookAt</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Globe</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Imagery + terrain mesh</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Entities &amp; Tiles</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Points, models, 3D Tiles</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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