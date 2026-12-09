<?php
// Topic 12.3: 3D Coordinates and Elevation
$topic_12_3 = <<<'HTML'
<p>
    A 3D coordinate has three values: east or longitude, north or latitude, and height. The height must always be tied to a clear reference surface.
    Ellipsoidal height (h) is measured from the WGS 84 ellipsoid, which GPS uses. Orthometric height (H) is measured from mean sea level, the geoid, which maps and levelling use.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Write a 3D coordinate with position and height</li>
    <li>Distinguish ellipsoidal height (h) from orthometric height (H)</li>
    <li>Explain the geoid gap formula h = H + N</li>
    <li>Identify standard 3D EPSG coordinate systems</li>
</ul>

<h3>Visual Guide: Height Reference Surfaces</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Ellipsoid (WGS 84)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Smooth mathematical surface used by GPS</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Geoid Gap (N)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Difference between ellipsoid and sea level</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Mean Sea Level</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Geoid surface used by maps and levelling</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Formula: h = H + N</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Ellipsoidal (h) vs. orthometric (H)</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Ellipsoid &rarr; Geoid Gap &rarr; Sea Level &rarr; Formula
</div>

<h3>Three values & The geoid gap</h3>
<ul>
    <li>A point is written as (x, y, z), or as (longitude, latitude, height) on the globe. The first two give the position on the map and the third gives the elevation.</li>
    <li>The two differ by the geoid height N, so <code>h = H + N</code>. The gap can be many metres, so mixing the two without conversion places objects in the air or under the ground.</li>
</ul>

<h3>Coordinate systems</h3>
<p>
    Common 3D systems are EPSG:4979 (WGS 84 with ellipsoidal height) and EPSG:4978 (Earth-centred X, Y, Z). Always record the vertical datum and the unit, usually metres.
</p>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Check the height reference of every dataset first. Differences of many metres usually come from mixed datums.</p>
</div>
HTML;

echo $topic_12_3;
?>