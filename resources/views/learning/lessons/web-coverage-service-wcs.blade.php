<?php
// Topic 11.11: Web Coverage Service (WCS)
$topic_11_11 = <<<'HTML'
<p>
    WCS returns raster data values (coverages), so clients can analyse cells instead of only viewing a picture.
    A WCS exchange delivers real raster values: the client asks, GeoServer cuts the raster and a GeoTIFF comes back.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Write a GetCoverage request</li>
    <li>Cut a subset</li>
    <li>Choose WMS or WCS</li>
</ul>

<h3>Visual Guide: One Coverage Request</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #1565C0; color: #fff; padding: 6px; font-weight: bold;">Client</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Sends GetCoverage</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">GeoServer</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Cuts the raster</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Raster</div>
        <div style="padding: 6px; background: #fff; flex: 1;">GeoTIFF with values</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Client &rarr; GeoServer &rarr; Raster
</div>

<h3>A GetCoverage request</h3>
<p>GetCoverage asks GeoServer for the cell values of a raster, and a subset cuts out just the area that you need.</p>
<div style="margin: 15px 0; padding: 10px 14px; background: #282A35; color: #fff; border-radius: 4px; font-family: monospace; font-size: 13px; overflow-x:auto;">
    http://localhost:8080/geoserver/ows<br>
    ?service=WCS&amp;version=2.0.1&amp;request=GetCoverage<br>
    &amp;coverageId=city_dem<br>
    &amp;format=image/tiff<br>
    &amp;subset=Long(78,79)<br>
    &amp;subset=Lat(20,21)
</div>

<h3>Main WCS requests</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left; width:35%;">Request</th>
            <th style="padding:10px; text-align:left; width:65%;">Purpose</th>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;">GetCapabilities</td>
            <td style="padding:10px; border:1px solid #ddd;">Lists the coverages</td>
        </tr>
        <tr style="background:#f9fbfd;">
            <td style="padding:10px; border:1px solid #ddd;">DescribeCoverage</td>
            <td style="padding:10px; border:1px solid #ddd;">Bands and CRS</td>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;">GetCoverage</td>
            <td style="padding:10px; border:1px solid #ddd;">Downloads cells</td>
        </tr>
    </table>
</div>
<ul>
    <li>A coverage is named workspace layer (double underscore) in WCS 2.0; formats include GeoTIFF, PNG, JPEG and ArcGrid, and WCS 2.0 extensions allow scaling and reprojection.</li>
    <li>Use WMS for display and WCS for analysis; QGIS and GDAL are typical WCS clients.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use WCS when you need the numbers; use WMS when you need the picture.</p>
</div>
HTML;

echo $topic_11_11;
?>