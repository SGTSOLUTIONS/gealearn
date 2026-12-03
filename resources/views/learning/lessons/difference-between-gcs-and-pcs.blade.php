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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 GCS Axes</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Latitude and Longitude</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">vs</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 PCS Axes</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Easting and Northing</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Units</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Degrees (&deg;) vs. Metres (m)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Best Role</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Global ref vs. local measure</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Globe reference &rarr; Flat map surface &rarr; Local distances &amp; areas &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">GCS: Globe &amp; Degrees</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">PCS: Flat Map &amp; Metres</div>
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