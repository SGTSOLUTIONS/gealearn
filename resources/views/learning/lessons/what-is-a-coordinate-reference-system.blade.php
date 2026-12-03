<?php
// CRS Topic 1: What is a Coordinate Reference System (CRS)?
$crs_1 = <<<'HTML'
<p>
    A Coordinate Reference System (CRS) maps coordinate pairs to exact locations on Earth. It tells GIS software how to interpret latitude/longitude or X/Y grid values. Every layer needs a valid CRS so coordinates display and align accurately.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Define a CRS</li>
    <li>Read both kinds of coordinates</li>
    <li>Name the parts of a CRS</li>
</ul>

<h3>Visual Guide: Coordinates &amp; CRS Role</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Raw Numbers</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Coordinates alone need CRS context</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Apply CRS</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Maps numbers to Earth &amp; units</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Lat / Lon</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Geographic angles in degrees (&deg;)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 X / Y Grid</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Easting &amp; Northing usually in metres</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 Map Place</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Finds your school accurately on map</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Coordinate pair &rarr; CRS definition &rarr; Degrees (&deg;) vs. Metres (m) &rarr; Verify CRS before analysis &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">13.0827&deg;, 80.2707&deg;</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Easting 620000 m, Northing 1445000 m</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Check Every Layer First</div>
</div>

<h3>Coordinate types at a glance</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Feature</th>
            <th style="padding:10px; text-align:left;">Geographic Coordinates</th>
            <th style="padding:10px; text-align:left;">Projected Coordinates</th>
        </tr>
        <tr><td style="padding:10px;">Coordinate Values</td><td style="padding:10px;">Latitude and Longitude</td><td style="padding:10px;">X and Y (Easting and Northing)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Measurement Units</td><td style="padding:10px;">Degrees (&deg;)</td><td style="padding:10px;">Usually metres (m)</td></tr>
        <tr><td style="padding:10px;">Sample Location</td><td style="padding:10px;">13.0827&deg;, 80.2707&deg;</td><td style="padding:10px;">Easting: 620000 m, Northing: 1445000 m</td></tr>
    </table>
</div>

<h3>Key takeaways</h3>
<ul>
    <li>X and Y (Easting and Northing) are used in projected coordinate systems; Latitude and Longitude are used in geographic coordinate systems.</li>
    <li>A simple example is locating your school on a map: the CRS tells GIS software where those coordinates sit on Earth.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Before any analysis, ask two questions of every layer: what is its CRS, and is it the one you expect?</p>
</div>
HTML;

echo $crs_1;
?>