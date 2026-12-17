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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Fixed Orbit</div>
        <div class="gx-body">Satellite circles Earth along a predictable orbital path</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Ground Swath</div>
        <div class="gx-body">Sensor scans a continuous strip of ground on one pass</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Revisit Cycle</div>
        <div class="gx-body">Returns over the same spot every 1 to 16 days</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Scene Tile</div>
        <div class="gx-body">Swath sliced into indexed grid tiles for download</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Orbital path &rarr; Strip scanning &rarr; Temporal repeat &rarr; Archive delivery &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">Sun-Synchronous (Polar)</div>
    <div class="gx-chip">Geostationary (Fixed Spot)</div>
    <div class="gx-chip">USGS EarthExplorer</div>
    <div class="gx-chip">Copernicus Browser</div>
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