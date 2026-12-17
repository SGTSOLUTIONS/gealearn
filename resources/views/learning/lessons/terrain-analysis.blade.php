<?php
// Topic 12.10: Terrain and Elevation Layers
$topic_12_10 = <<<'HTML'
<p>
    Terrain layers give the 3D shape of the ground. They are built from elevation data such as a DEM and displayed as a mesh under the imagery.
    A DEM is a raster where each cell stores a height. For 3D display it is turned into a mesh of small triangles and cut into tiles so it can be streamed.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Convert a DEM raster into a streamable terrain mesh</li>
    <li>Choose appropriate elevation resolution for regional vs. site work</li>
    <li>Distinguish a bare-earth DTM from a surface DSM</li>
</ul>

<h3>Visual Guide: From DEM to Mesh</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 DEM</div>
        <div class="gx-body">Raster of cell heights</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Terrain Mesh</div>
        <div class="gx-body">Triangle tiles built from DEM</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Imagery</div>
        <div class="gx-body">Photo draped on mesh</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Exaggeration</div>
        <div class="gx-body">Optional scaling (e.g. &times;2)</div>
    </div>
</div>
<div class="gx-caption">
    DEM &rarr; Mesh &rarr; Imagery &rarr; Exaggeration
</div>

<h3>Resolution & Ground vs Surface</h3>
<ul>
    <li><strong>Resolution:</strong> Cell size sets the level of detail. A 30 m DEM suits regional views, while 1 to 5 m LiDAR or drone terrain suits city and site work. Finer data means much larger files.</li>
    <li><strong>Using your own terrain:</strong> Project areas often use local terrain made from LiDAR or drone surveys. It can be tiled with tools such as Cesium ion or a terrain server and loaded in place of the global terrain.</li>
    <li><strong>Ground or surface:</strong> A terrain model (DTM) is the bare ground, while a surface model (DSM) includes buildings and trees. Use the DTM as terrain and place buildings on top of it.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use a bare-earth model (DTM) for the terrain. A surface model with buildings built in will double the heights.</p>
</div>
HTML;

echo $topic_12_10;
?>