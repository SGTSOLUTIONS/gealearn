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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Latitude (&plusmn;90&deg;)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">-90&deg; South to +90&deg; North (0&deg; Equator)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&amp;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Longitude (&plusmn;180&deg;)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">-180&deg; West to +180&deg; East (0&deg; Prime)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 DD &amp; DMS</div>
        <div style="padding: 6px; background: #fff; flex: 1;">DD = D + (M/60) + (S/3600)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Lon Shrinks</div>
        <div style="padding: 6px; background: #fff; flex: 1;">111 km &times; cos(lat) to 0 at poles</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; South &amp; West take negative signs &rarr; Most GIS stores X = Longitude, Y = Latitude &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">DD: 20.5, 78.0</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">DMS: 20&deg; 30' 00" N, 78&deg; 00' 00" E</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">1' Lat &asymp; 1.85 km (1 nm)</div>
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