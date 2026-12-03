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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 GPS Height (h)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Ellipsoidal height from GNSS</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">=</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Sea Level (H)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Orthometric height above geoid</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">+</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Geoid Sep (N)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Roughly -105 m to +85 m</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Match Models</div>
        <div style="padding: 6px; background: #fff; flex: 1;">EGM96 vs. EGM2008</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Formula: h = H + N &rarr; Geoid approximates mean sea level &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">SRTM DEM &rarr; EGM96</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Copernicus DEM &rarr; EGM2008</div>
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