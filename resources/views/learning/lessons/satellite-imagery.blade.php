<?php
// Topic 6.2: Satellite Imagery
$topic_6_2 = <<<'HTML'
<p>
    Satellite imagery is a picture of the Earth recorded by sensors on orbiting satellites. Each image is a raster of pixels with one or more bands.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Describe satellite imagery</li>
    <li>Compare common image sources</li>
    <li>Know where to download free images</li>
    <li>Check a scene before downloading</li>
</ul>

<h3>Visual Guide: Orbit, Swath &amp; Scene Acquisition</h3>
<div style="display: flex; justify-content: space-between; align-items: stretch; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="width: 22%; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Fixed Orbit</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Satellite circles Earth along a predictable orbital path</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 22%; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Ground Swath</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Sensor scans a continuous strip of ground on one pass</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 22%; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Revisit Cycle</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Returns over the same spot every 1 to 16 days</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 22%; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Scene Tile</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Swath sliced into indexed grid tiles for download</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Orbital path &rarr; Strip scanning &rarr; Temporal repeat &rarr; Archive delivery &rarr;
</div>

<div style="display: flex; justify-content: space-around; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Sun-Synchronous (Polar)</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Geostationary (Fixed Spot)</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">USGS EarthExplorer</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Copernicus Browser</div>
</div>

<h3>Common sources (pixel size and revisit time)</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Source</th>
            <th style="padding:10px; text-align:left;">Pixel size</th>
            <th style="padding:10px; text-align:left;">Revisit</th>
            <th style="padding:10px; text-align:left;">Cost</th>
        </tr>
        <tr><td style="padding:10px;">Landsat 8/9</td><td style="padding:10px;">30 m</td><td style="padding:10px;">16 days</td><td style="padding:10px;">Free</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Sentinel-2</td><td style="padding:10px;">10 m</td><td style="padding:10px;">About 5 days</td><td style="padding:10px;">Free</td></tr>
        <tr><td style="padding:10px;">MODIS</td><td style="padding:10px;">250 m &ndash; 1 km</td><td style="padding:10px;">Daily</td><td style="padding:10px;">Free</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Commercial</td><td style="padding:10px;">0.3 &ndash; 3 m</td><td style="padding:10px;">On request (tasking)</td><td style="padding:10px;">Paid</td></tr>
    </table>
</div>

<h3>Before you download</h3>
<ul>
    <li>Free sources &ndash; USGS EarthExplorer (Landsat), the Copernicus browser (Sentinel) and NASA Earthdata (MODIS).</li>
    <li>Orbits &ndash; polar sun-synchronous orbits pass at the same local time each day; geostationary orbits stay over one spot (weather satellites).</li>
    <li>Check first &ndash; date, cloud cover, resolution and processing level.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Filter by cloud cover below 10% when searching, then check the preview before downloading.</p>
</div>
HTML;

echo $topic_6_2;
?>