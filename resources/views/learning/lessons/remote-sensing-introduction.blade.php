<?php
// Topic 6.1: Remote Sensing Introduction
$topic_6_1 = <<<'HTML'
<p>
    Remote sensing collects information about the Earth's surface from a distance, using sensors on satellites, aircraft or drones, without touching the ground.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Define remote sensing</li>
    <li>Tell passive from active sensors</li>
    <li>Name the main platforms</li>
    <li>Link satellite images to GIS</li>
</ul>

<h3>Visual Guide: How Remote Sensing Works</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Sunlight</div>
        <div class="gx-body">Energy from the sun reaches the surface</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Reflectance</div>
        <div class="gx-body">Surface reflects energy differently by material</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Sensor</div>
        <div class="gx-body">Satellite or drone records reflected energy</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Data</div>
        <div class="gx-body">Sent to ground station as pixel values</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 GIS</div>
        <div class="gx-body">Raster combined with vector layers</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Energy source &rarr; Surface interaction &rarr; Detection &rarr; Processing &rarr; Analysis &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">Passive sensor (optical)</div>
    <div class="gx-chip">Active sensor (radar, LiDAR)</div>
    <div class="gx-chip">Satellite</div>
    <div class="gx-chip">Aircraft</div>
    <div class="gx-chip">Drone (UAV)</div>
</div>

<h3>Passive and active sensors</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Sensor</th>
            <th style="padding:10px; text-align:left;">How it works</th>
            <th style="padding:10px; text-align:left;">Examples</th>
        </tr>
        <tr><td style="padding:10px;">Passive</td><td style="padding:10px;">Records natural energy such as sunlight</td><td style="padding:10px;">Optical imagery</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Active</td><td style="padding:10px;">Sends its own signal</td><td style="padding:10px;">Radar, LiDAR</td></tr>
    </table>
</div>

<h3>Platforms and links to GIS</h3>
<ul>
    <li>Platforms &ndash; satellites, aircraft and drones (UAVs); ground instruments are used for field checks.</li>
    <li>What a sensor records &ndash; energy reflected or emitted by surfaces, stored as numbers in the pixels of an image.</li>
    <li>Why it is useful &ndash; it covers large areas, repeats over time and reaches places that are hard to visit.</li>
    <li>GIS link &ndash; images are rasters, so they can be classified, measured and combined with vector layers.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always ask what energy the sensor measures and at what resolution; that decides what you can map.</p>
</div>
HTML;

echo $topic_6_1;
?>