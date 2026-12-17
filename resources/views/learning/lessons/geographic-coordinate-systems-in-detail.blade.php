<?php
// CRS Topic 5: Geographic Coordinate Systems in Detail
$crs_5 = <<<'HTML'
<p>
    A geographic coordinate system uses angular coordinates relative to the Equator and Prime Meridian. Latitude spans &minus;90&deg; to +90&deg; and longitude spans &minus;180&deg; to +180&deg; in DD or DMS format. Degrees are angles rather than fixed lengths because longitude spacing shrinks toward the poles.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Read latitude/longitude ranges</li>
    <li>Convert degree formats</li>
    <li>Explain why degrees are unsuitable for distance</li>
</ul>

<h3>Visual Guide: Graticule, Ranges &amp; Ground Lengths</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Latitude (&plusmn;90&deg;)</div>
        <div class="gx-body">-90&deg; South to +90&deg; North (0&deg; Equator)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Longitude (&plusmn;180&deg;)</div>
        <div class="gx-body">-180&deg; West to +180&deg; East (0&deg; Prime)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 DD &amp; DMS</div>
        <div class="gx-body">DD = D + (M/60) + (S/3600)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Lon Shrinks</div>
        <div class="gx-body">111 km &times; cos(lat) to 0 at poles</div>
    </div>
</div>

<div class="gx-caption">
    &larr; South &amp; West take negative signs &rarr; Most GIS stores X = Longitude, Y = Latitude &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">DD: 20.5, 78.0</div>
    <div class="gx-chip">DMS: 20&deg; 30' 00" N, 78&deg; 00' 00" E</div>
    <div class="gx-chip">1' Lat &asymp; 1.85 km (1 nm)</div>
</div>

<h3>Approximate ground lengths</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Angular Quantity</th>
            <th style="padding:10px; text-align:left;">Approximate Ground Length</th>
        </tr>
        <tr><td style="padding:10px;">1&deg; of latitude</td><td style="padding:10px;">About 111 km everywhere on Earth</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">1&deg; of longitude</td><td style="padding:10px;">About 111 km at the Equator, shrinking to 0 km at the poles (111 km &times; cos latitude)</td></tr>
        <tr><td style="padding:10px;">1 minute (1') of latitude</td><td style="padding:10px;">About 1.85 km (one nautical mile)</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Degrees are angles, not lengths &mdash; never read a distance or land area directly from degree values.</p>
</div>
HTML;

echo $crs_5;
?>