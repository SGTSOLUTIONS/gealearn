<?php
// Topic 12.1: Introduction to 3D GIS
$topic_12_1 = <<<'HTML'
<p>
    3D GIS stores, analyses and displays spatial data with height as well as position, so terrain, buildings and underground features can be seen as real volumes.
    A 3D GIS adds a third value, height (Z), to every feature. Instead of flat footprints, you work with terrain surfaces, buildings with real heights and objects above or below ground.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain what 3D GIS stores and displays</li>
    <li>Identify analyses that require a 3D scene</li>
    <li>Name typical datasets used in a 3D scene</li>
    <li>Recognise common applications of 3D GIS</li>
</ul>

<h3>Visual Guide: What 3D Adds</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Height (Z)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Every feature has elevation</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Volume</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Buildings and terrain have mass</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Visibility</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Line of sight and shadows</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Realism</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Easy for anyone to understand</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Height &rarr; Volume &rarr; Visibility &rarr; Realism
</div>

<h3>What it can do</h3>
<p>
    It supports analysis that 2D maps cannot do well: shadow studies, line of sight, flood depth, volume and view from a window. It also makes results easier for non-experts to understand.
</p>

<h3>Typical data & Where it is used</h3>
<ul>
    <li>A 3D scene is built from a terrain model (DEM), imagery draped on it, building models and sometimes point clouds from LiDAR or drones. Each part has its own format and level of detail.</li>
    <li>Common uses are smart cities, urban planning, utilities, property and land management, disaster planning and tourism. Web viewers such as CesiumJS let anyone open the scene in a browser.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Start with a simple scene: terrain plus extruded buildings. It teaches most of the key ideas.</p>
</div>
HTML;

echo $topic_12_1;
?>