<?php
// Topic 12.9: Extruding Building Footprints
$topic_12_9 = <<<'HTML'
<p>
    Extrusion turns a 2D footprint polygon into a 3D block by pushing it upward by a height value.
    A footprint is a flat polygon with an attribute for height or number of floors. Extrusion lifts it to that height and adds walls and a roof, which gives a quick LOD1 building.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain footprint extrusion into LOD1 blocks</li>
    <li>Estimate building height from floor counts</li>
    <li>Extrude polygons in Cesium, QGIS and PostGIS</li>
</ul>

<h3>Visual Guide: Footprint Extrusion Workflow</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 2D Footprint</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Closed polygon (floors = 5)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Height Value</div>
        <div style="padding: 6px; background: #fff; flex: 1;">floors &times; 3 m = 15 m</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Extrude Upward</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Adds walls and flat roof</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 3D Prism</div>
        <div style="padding: 6px; background: #fff; flex: 1;">LOD1 building block</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Footprint &rarr; Height Value &rarr; Extrude &rarr; 3D Prism
</div>

<h3>Height values & Quality checks</h3>
<ul>
    <li><strong>Height values:</strong> If only floors are known, estimate the height as floors times about 3 m. Real heights from LiDAR or surveys are better, so note which kind your data uses.</li>
    <li><strong>How to do it:</strong> In Cesium, a polygon entity has a height and an extrudedHeight. In QGIS you can use the 3D map view with an extrusion setting, and PostGIS has ST_Extrude.</li>
    <li><strong>Quality checks:</strong> Check that footprints are valid and closed, with no overlaps, and that heights are in the same unit as the ground. Sort out buildings on slopes by using the lowest ground height.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Handle missing heights early. Fill them with a clear rule and mark them so users know they are estimates.</p>
</div>
HTML;

echo $topic_12_9;
?>