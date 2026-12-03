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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 60 Zones (6&deg;)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">80&deg;S to 84&deg;N; scale 0.9996</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 False Easting</div>
        <div style="padding: 6px; background: #fff; flex: 1;">500,000 m on central meridian</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 False Northing</div>
        <div style="padding: 6px; background: #fff; flex: 1;">0 m North; 10,000,000 m South</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Zone Formula</div>
        <div style="padding: 6px; background: #fff; flex: 1;">floor((Lon + 180) / 6) + 1</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 Chennai 44N</div>
        <div style="padding: 6px; background: #fff; flex: 1;">80.27&deg;E &rarr; Zone 44N (EPSG:32644)</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Numbered 1&ndash;60 east from 180&deg;W &rarr; Central meridian = (6 &times; Zone) &minus; 183 &rarr; 326xx North / 327xx South &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Polar Regions: UPS</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">False Easting Prevents Negative X</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">EPSG:32644 (Chennai 80.27&deg;E)</div>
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