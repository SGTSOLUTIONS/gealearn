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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Datum</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Model of the Earth's shape</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Projection</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Flattening the globe</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Coordinates</div>
        <div style="padding: 6px; background: #fff; flex: 1;">X/Y or Lat/Lon values</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 EPSG Code</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Unique ID (e.g., 4326)</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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