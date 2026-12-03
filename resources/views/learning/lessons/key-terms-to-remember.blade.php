<?php
// CRS Topic 18: Key Terms to Remember
$crs_18 = <<<'HTML'
<p>
    Core CRS terms connect spatial concepts &mdash; such as latitude/longitude, Easting/Northing, datums, and ellipsoids &mdash; to GIS tools. Knowing GCS vs. PCS, EPSG codes, and projections prevents confusion during data preparation and analysis. Distinguishing Assign CRS from Reproject CRS ensures coordinate metadata and values stay accurate.
</p>

<h3>Visual Guide: Core CRS Vocabulary</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Lat / Lon</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Equator &amp; Prime Meridian angles</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&harr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 GCS / PCS</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Geographic vs. projected coords</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&harr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Datum / Ellipsoid</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Reference frame &amp; shape model</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&harr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Assign / Reproject</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Label metadata vs. convert values</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Easting = X, Northing = Y, EPSG = unique CRS ID &rarr;
</div>

<h3>Glossary</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Term</th>
            <th style="padding:10px; text-align:left;">Simple Meaning</th>
        </tr>
        <tr><td style="padding:10px;">CRS</td><td style="padding:10px;">System used to identify locations on Earth</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Latitude</td><td style="padding:10px;">Position north or south of the Equator</td></tr>
        <tr><td style="padding:10px;">Longitude</td><td style="padding:10px;">Position east or west of the Prime Meridian</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">GCS</td><td style="padding:10px;">Coordinate system using latitude and longitude</td></tr>
        <tr><td style="padding:10px;">PCS</td><td style="padding:10px;">Coordinate system using projected coordinates</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Easting</td><td style="padding:10px;">X-coordinate in a projected CRS</td></tr>
        <tr><td style="padding:10px;">Northing</td><td style="padding:10px;">Y-coordinate in a projected CRS</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">EPSG</td><td style="padding:10px;">Unique identification code used to identify a CRS</td></tr>
        <tr><td style="padding:10px;">Reprojection</td><td style="padding:10px;">Converting coordinates from one CRS to another</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Assign CRS</td><td style="padding:10px;">Defining which CRS existing coordinates already belong to without changing values</td></tr>
        <tr><td style="padding:10px;">Datum</td><td style="padding:10px;">Reference framework defining the position and shape of the Earth for measurements</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Ellipsoid</td><td style="padding:10px;">Mathematical model approximating the shape of the Earth</td></tr>
        <tr><td style="padding:10px;">Map Projection</td><td style="padding:10px;">Method of converting locations on the Earth's curved surface onto a flat map</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Keep this glossary handy when reviewing layer properties or troubleshooting coordinate mismatches.</p>
</div>
HTML;

echo $crs_18;
?>