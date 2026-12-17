<?php
// CRS Topic 7: Vertical Reference Systems
$crs_7 = <<<'HTML'
<p>
    A vertical reference system defines elevation (Z) above a reference surface such as an ellipsoid or geoid. Ellipsoidal height (h) relates to orthometric height above mean sea level (H) via geoid separation (N): h = H + N. Always match vertical models like EGM96 or EGM2008 before comparing GPS elevations with a DEM.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Distinguish ellipsoidal from orthometric height</li>
    <li>Understand geoid models</li>
</ul>

<h3>Visual Guide: Ellipsoidal Height vs. Orthometric Height</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 GPS Height (h)</div>
        <div class="gx-body">Ellipsoidal height from GNSS</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Sea Level (H)</div>
        <div class="gx-body">Orthometric height above geoid</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Geoid Sep (N)</div>
        <div class="gx-body">Roughly -105 m to +85 m</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Match Models</div>
        <div class="gx-body">EGM96 vs. EGM2008</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Formula: h = H + N &rarr; Geoid approximates mean sea level &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">SRTM DEM &rarr; EGM96</div>
    <div class="gx-chip">Copernicus DEM &rarr; EGM2008</div>
</div>

<h3>Vertical models</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Vertical Dataset / Model</th>
            <th style="padding:10px; text-align:left;">Reference Detail</th>
        </tr>
        <tr><td style="padding:10px;">EGM96 &amp; EGM2008</td><td style="padding:10px;">Global gravitational geoid models used to convert raw GPS ellipsoidal heights to orthometric elevations</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">SRTM vs. Copernicus DEM</td><td style="padding:10px;">SRTM elevation data references EGM96, whereas Copernicus DEM references EGM2008</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Never subtract or add raw GPS heights directly against a Digital Elevation Model (DEM) without verifying that both use the same vertical datum.</p>
</div>
HTML;

echo $crs_7;
?>