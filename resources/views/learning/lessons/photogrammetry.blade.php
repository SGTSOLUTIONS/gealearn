<?php
// Topic 12.11: Photogrammetry and Point Clouds
$topic_12_11 = <<<'HTML'
<p>
    Photogrammetry builds 3D models from overlapping photos. Point clouds are millions of X, Y, Z points from photos or LiDAR.
    Drone photos with about 80 percent forward and 60 percent side overlap are matched by Structure from Motion software to compute the 3D position of each point in the scene.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain Structure from Motion photogrammetry</li>
    <li>List standard photogrammetry outputs</li>
    <li>Compare LiDAR point clouds and photogrammetric capture</li>
</ul>

<h3>Visual Guide: Photogrammetry Processing Pipeline</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Overlapping Photos</div>
        <div style="padding: 6px; background: #fff; flex: 1;">80% forward, 60% side overlap</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Point Cloud</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Structure from Motion / LiDAR</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Mesh &amp; Ortho</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Textured mesh, DSM &amp; orthomosaic</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Ground Control</div>
        <div style="padding: 6px; background: #fff; flex: 1;">GCPs &amp; GNSS tie to real CRS</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Photos &rarr; Point Cloud &rarr; Mesh &rarr; Control
</div>

<h3>Outputs & Accuracy</h3>
<ul>
    <li><strong>Outputs:</strong> The usual products are a point cloud, a textured 3D mesh, a DSM and an orthomosaic, which is a corrected map-like photo. Each can be loaded into a GIS or Cesium.</li>
    <li><strong>LiDAR:</strong> LiDAR measures distance with laser pulses and gives accurate heights (LAS / LAZ), even through gaps in trees. Points can be classified into ground, vegetation and buildings.</li>
    <li><strong>Accuracy:</strong> Ground control points and a good GNSS receiver tie the model to real coordinates. Check the result against known points before using it for measurement.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Plan overlap and control points before the flight. Fixing poor photo coverage afterwards is rarely possible.</p>
</div>
HTML;

echo $topic_12_11;
?>