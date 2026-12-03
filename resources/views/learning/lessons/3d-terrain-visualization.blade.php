<?php
// Topic 7.13: 3D Terrain Visualization
$topic_7_13 = <<<'HTML'
<p>
    3D terrain visualization renders elevation models as shaded, textured three-dimensional landscapes for intuitive landform inspection.
    Combining hillshade, elevation color ramps, and draped imagery highlights ridges and valleys while controlled exaggeration avoids false steepness.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain draping on a DEM</li>
    <li>Define vertical exaggeration</li>
    <li>Set terrain in QGIS</li>
    <li>Keep navigation smooth</li>
</ul>
<h3>Visual Guide: Building &amp; Scaling a 3D Terrain View</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 DEM Surface</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Supplies 3D elevation shape</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Drape Layers</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Imagery, topo maps &amp; vector lines</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Exaggeration</div>
        <div style="padding: 6px; background: #fff; flex: 1;">1x true scale vs. 1.5&ndash;3x relief boost</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Smooth Nav</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Tune terrain resolution &amp; tile size</div>
    </div>
</div>
<h3>Draping on a DEM</h3>
<p>
    A DEM supplies the underlying 3D elevation shape while imagery, topographic maps, or vector lines drape over it.
    In the QGIS 3D view, open Configure and assign your DEM as the terrain surface.
</p>

<h3>Vertical Exaggeration &amp; Smooth Navigation</h3>
<p>
    Vertical exaggeration scales heights (such as 2x or 3x) to make subtle relief easier to read while distorting true slopes.
    Lower the terrain resolution or tile size when needed to keep 3D pan and zoom smooth.
</p>



<h3>Building a terrain view</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Item</th>
            <th style="padding:10px; text-align:left;">Detail</th>
        </tr>
        <tr><td style="padding:10px;">Surface</td><td style="padding:10px;">A DEM supplies the terrain shape</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Draped layers</td><td style="padding:10px;">Aerial imagery, topographic maps, and vector lines</td></tr>
        <tr><td style="padding:10px;">QGIS setting</td><td style="padding:10px;">In the 3D view, open Configure and set the terrain to your DEM</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Smooth navigation</td><td style="padding:10px;">Lower the terrain resolution or tile size</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> A small exaggeration (1.5&ndash;2x) usually reads better than a large one.</p>
</div>
HTML;

echo $topic_7_13;
?>