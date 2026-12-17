<?php
// Topic 15.18: Coordinate Systems Reference
$topic_15_18 = <<<'HTML'
<p>
    A Coordinate Reference System (CRS) defines how the 2D or 3D coordinates on a map relate to real locations on the Earth.
    It consists of a datum (the model of the Earth) and a projection (how the curved Earth is flattened onto a map).
</p>

<h3>Learning goals</h3>
<ul>
    <li>Differentiate geographic and projected systems</li>
    <li>Know the standard EPSG codes</li>
    <li>Reproject data correctly</li>
</ul>

<h3>Visual Guide: The CRS Workflow</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Datum</div>
        <div class="gx-body">Model of the Earth's shape</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Projection</div>
        <div class="gx-body">Flattening the globe</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Coordinates</div>
        <div class="gx-body">X/Y or Lat/Lon values</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 EPSG Code</div>
        <div class="gx-body">Unique ID (e.g., 4326)</div>
    </div>
</div>
<div class="gx-caption">
    Datum &rarr; Projection &rarr; Coordinates &rarr; EPSG
</div>

<h3>Common EPSG Codes</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left; width:35%;">Code</th>
            <th style="padding:10px; text-align:left; width:65%;">Description</th>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;">EPSG:4326</td>
            <td style="padding:10px; border:1px solid #ddd;">WGS 84 (Geographic). Standard for GPS and GeoJSON. Uses degrees.</td>
        </tr>
        <tr style="background:#f9fbfd;">
            <td style="padding:10px; border:1px solid #ddd;">EPSG:3857</td>
            <td style="padding:10px; border:1px solid #ddd;">Web Mercator. Standard for web maps (Google Maps, OSM). Uses metres.</td>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;">EPSG:326XX</td>
            <td style="padding:10px; border:1px solid #ddd;">WGS 84 / UTM zone XXN. Used for accurate local measurements.</td>
        </tr>
    </table>
</div>

<h3>Geographic vs Projected</h3>
<ul>
    <li><strong>Geographic (e.g., 4326):</strong> Uses a 3D spherical surface. Best for storing global data. Units are decimal degrees.</li>
    <li><strong>Projected (e.g., 3857, UTM):</strong> Flattens the Earth onto a 2D plane. Best for web display and distance/area calculations. Units are linear (metres/feet).</li>
    <li><strong>On-the-fly Reprojection:</strong> GIS software (QGIS, GeoServer) can transform data from its native CRS to a different display CRS dynamically.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always calculate area or distance using a projected CRS (like a local UTM zone), never in EPSG:4326, as degrees are not consistent in size.</p>
</div>
HTML;

echo $topic_15_18;
?>