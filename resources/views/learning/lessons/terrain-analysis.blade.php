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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 DEM</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Raster of cell heights</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Terrain Mesh</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Triangle tiles built from DEM</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Imagery</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Photo draped on mesh</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Exaggeration</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Optional scaling (e.g. &times;2)</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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