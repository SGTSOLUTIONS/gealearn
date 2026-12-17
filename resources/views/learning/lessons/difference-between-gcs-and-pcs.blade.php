<?php
// CRS Topic 4: Difference Between GCS and PCS
$crs_4 = <<<'HTML'
<p>
    A Geographic CRS uses angular latitude and longitude in degrees to reference positions on the globe. A Projected CRS uses flat Easting and Northing coordinates in metres for planar map geometry. Use a GCS for global location reference and a PCS for local distance and area measurements.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Compare coordinate notation, units, geometry, and analytical roles</li>
</ul>

<h3>Visual Guide: Choosing GCS vs. PCS</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 GCS Axes</div>
        <div class="gx-body">Latitude and Longitude</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 PCS Axes</div>
        <div class="gx-body">Easting and Northing</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Units</div>
        <div class="gx-body">Degrees (&deg;) vs. Metres (m)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Best Role</div>
        <div class="gx-body">Global ref vs. local measure</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Globe reference &rarr; Flat map surface &rarr; Local distances &amp; areas &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">GCS: Globe &amp; Degrees</div>
    <div class="gx-chip">PCS: Flat Map &amp; Metres</div>
</div>

<h3>Side-by-side comparison</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Geographic CRS (GCS)</th>
            <th style="padding:10px; text-align:left;">Projected CRS (PCS)</th>
        </tr>
        <tr><td style="padding:10px;">Uses latitude and longitude</td><td style="padding:10px;">Uses Easting and Northing</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Coordinates are in degrees</td><td style="padding:10px;">Coordinates are usually in metres</td></tr>
        <tr><td style="padding:10px;">Represents locations on the globe</td><td style="padding:10px;">Represents locations on a flat map</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Useful for global location reference</td><td style="padding:10px;">Useful for local mapping and measurements</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use a geographic CRS to say where something is globally; use a projected CRS to measure distances and areas locally.</p>
</div>
HTML;

echo $crs_4;
?>