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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Overlapping Photos</div>
        <div class="gx-body">80% forward, 60% side overlap</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Point Cloud</div>
        <div class="gx-body">Structure from Motion / LiDAR</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Mesh &amp; Ortho</div>
        <div class="gx-body">Textured mesh, DSM &amp; orthomosaic</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Ground Control</div>
        <div class="gx-body">GCPs &amp; GNSS tie to real CRS</div>
    </div>
</div>
<div class="gx-caption">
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