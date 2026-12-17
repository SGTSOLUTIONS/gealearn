<?php
// Topic 11.9: Web Map Service (WMS)
$topic_11_9 = <<<'HTML'
<p>
    WMS returns ready-made map images for a requested area, size and CRS, so any client can show the layer.
    A WMS exchange is simple: the client asks for a map, GeoServer reads the data and draws it, and an image comes back.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Write a GetMap request</li>
    <li>Name the main WMS requests</li>
    <li>Request a legend</li>
</ul>

<h3>Visual Guide: One Map Request</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Client</div>
        <div class="gx-body">Sends GetMap</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">GeoServer</div>
        <div class="gx-body">Reads and draws</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Image</div>
        <div class="gx-body">PNG or JPEG</div>
    </div>
</div>
<div class="gx-caption">
    Client &rarr; GeoServer &rarr; Image
</div>

<h3>A GetMap request</h3>
<p>GetMap asks GeoServer to draw a picture of a layer for a given area and size, and it returns the picture as an image file.</p>
<div style="margin: 15px 0; padding: 10px 14px; background: #282A35; color: #fff; border-radius: 4px; font-family: monospace; font-size: 13px; overflow-x:auto;">
    http://localhost:8080/geoserver/city/wms<br>
    ?service=WMS&amp;version=1.1.0&amp;request=GetMap<br>
    &amp;layers=city:wards<br>
    &amp;bbox=78.0,20.0,79.0,21.0<br>
    &amp;width=768&amp;height=768<br>
    &amp;srs=EPSG:4326&amp;format=image/png
</div>

<h3>Main WMS requests</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left; width:35%;">Request</th>
            <th style="padding:10px; text-align:left; width:65%;">Purpose</th>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;">GetCapabilities</td>
            <td style="padding:10px; border:1px solid #ddd;">Lists the layers</td>
        </tr>
        <tr style="background:#f9fbfd;">
            <td style="padding:10px; border:1px solid #ddd;">GetMap</td>
            <td style="padding:10px; border:1px solid #ddd;">Draws a map image (layers, bbox, width, height, CRS, format)</td>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;">GetFeatureInfo</td>
            <td style="padding:10px; border:1px solid #ddd;">Returns attributes at a clicked pixel</td>
        </tr>
        <tr style="background:#f9fbfd;">
            <td style="padding:10px; border:1px solid #ddd;">GetLegendGraphic</td>
            <td style="padding:10px; border:1px solid #ddd;">Returns a legend image</td>
        </tr>
    </table>
</div>
<ul>
    <li>Formats: PNG, JPEG, GIF, plus PDF, SVG and GeoTIFF; add transparent=true with image/png. Test with Layer Preview or paste the URL into a browser.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always request GetCapabilities first to confirm the exact layer names.</p>
</div>
HTML;

echo $topic_11_9;
?>