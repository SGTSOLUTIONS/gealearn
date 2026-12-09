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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #1565C0; color: #fff; padding: 6px; font-weight: bold;">Client</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Sends GetMap</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">GeoServer</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Reads and draws</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Image</div>
        <div style="padding: 6px; background: #fff; flex: 1;">PNG or JPEG</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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