<?php
// CRS Topic 9: Projected Coordinate Systems and UTM
$crs_9 = <<<'HTML'
<p>
    Universal Transverse Mercator (UTM) divides the globe into 60 north-south zones, each 6&deg; wide in longitude. It uses metre coordinates with a 0.9996 central scale factor, 500,000 m false easting, and hemisphere false northings. WGS 84 UTM zones use EPSG:326xx in the Northern Hemisphere and EPSG:327xx in the Southern Hemisphere.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Read UTM zone specifications</li>
    <li>Calculate a UTM zone from longitude</li>
</ul>

<h3>Visual Guide: UTM Parameters &amp; Zone Calculation</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 60 Zones (6&deg;)</div>
        <div class="gx-body">80&deg;S to 84&deg;N; scale 0.9996</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 False Easting</div>
        <div class="gx-body">500,000 m on central meridian</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 False Northing</div>
        <div class="gx-body">0 m North; 10,000,000 m South</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Zone Formula</div>
        <div class="gx-body">floor((Lon + 180) / 6) + 1</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Chennai 44N</div>
        <div class="gx-body">80.27&deg;E &rarr; Zone 44N (EPSG:32644)</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Numbered 1&ndash;60 east from 180&deg;W &rarr; Central meridian = (6 &times; Zone) &minus; 183 &rarr; 326xx North / 327xx South &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">Polar Regions: UPS</div>
    <div class="gx-chip">False Easting Prevents Negative X</div>
    <div class="gx-chip">EPSG:32644 (Chennai 80.27&deg;E)</div>
</div>

<h3>UTM specifications</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">UTM Parameter</th>
            <th style="padding:10px; text-align:left;">Specification</th>
        </tr>
        <tr><td style="padding:10px;">Latitude Coverage</td><td style="padding:10px;">80&deg; S to 84&deg; N (polar regions use Universal Polar Stereographic)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Central Scale Factor</td><td style="padding:10px;">0.9996 along the zone's central meridian</td></tr>
        <tr><td style="padding:10px;">False Easting</td><td style="padding:10px;">500,000 m assigned to the central meridian (prevents negative X values)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">False Northing</td><td style="padding:10px;">0 m at the Equator for Northern Hemisphere; 10,000,000 m at the Equator for Southern Hemisphere</td></tr>
        <tr><td style="padding:10px;">WGS 84 EPSG Pattern</td><td style="padding:10px;">EPSG:326xx for North zones; EPSG:327xx for South zones (where xx = zone number)</td></tr>
    </table>
</div>

<h3>Formulas and worked example</h3>
<ul>
    <li>UTM Zone Formula: <code>Zone = floor((Longitude + 180) / 6) + 1</code> and <code>Central Meridian = (6 &times; Zone) &minus; 183</code>.</li>
    <li>Worked example: Longitude 80.27&deg; E (Chennai, Northern Hemisphere) &rarr; <code>floor((80.27 + 180) / 6) + 1</code> = Zone 44N (EPSG:32644).</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Check both the zone number and hemisphere (North vs. South) so your false northing and EPSG code match your study area.</p>
</div>
HTML;

echo $crs_9;
?>