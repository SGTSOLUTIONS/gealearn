<?php
// Topic 11.16: Connecting GeoServer with OpenLayers
$topic_11_16 = <<<'HTML'
<p>
    OpenLayers is a JavaScript library that can display maps from GeoServer services in any modern browser.
    You connect it by pointing an OpenLayers layer at a GeoServer WMS or WMTS endpoint and layer name.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Add a WMS or WMTS layer in OpenLayers</li>
    <li>Write the URL parameters</li>
    <li>Debug a blank map</li>
</ul>

<h3>Visual Guide: The Connection Path</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Browser</div>
        <div class="gx-body">OpenLayers map</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Request</div>
        <div class="gx-body">WMS GetMap / WMTS GetTile</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">GeoServer</div>
        <div class="gx-body">Reads the layer</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Map</div>
        <div class="gx-body">Rendered on the page</div>
    </div>
</div>
<div class="gx-caption">
    Browser &rarr; Request &rarr; GeoServer &rarr; Map
</div>

<h3>Adding a WMS layer</h3>
<div style="margin: 15px 0; padding: 10px 14px; background: #282A35; color: #fff; border-radius: 4px; font-family: monospace; font-size: 13px; overflow-x:auto;">
    const layer = new ol.layer.Tile({<br>
    &nbsp;&nbsp;source: new ol.source.TileWMS({<br>
    &nbsp;&nbsp;&nbsp;&nbsp;url: 'http://localhost:8080/geoserver/city/wms',<br>
    &nbsp;&nbsp;&nbsp;&nbsp;params: {'LAYERS': 'city:wards', 'TILED': true},<br>
    &nbsp;&nbsp;&nbsp;&nbsp;serverType: 'geoserver'<br>
    &nbsp;&nbsp;})<br>
    });<br>
    map.addLayer(layer);
</div>

<h3>Common parameters</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left; width:35%;">Parameter</th>
            <th style="padding:10px; text-align:left; width:65%;">Meaning</th>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;">LAYERS</td>
            <td style="padding:10px; border:1px solid #ddd;">Full layer name, e.g. city:wards</td>
        </tr>
        <tr style="background:#f9fbfd;">
            <td style="padding:10px; border:1px solid #ddd;">TILED</td>
            <td style="padding:10px; border:1px solid #ddd;">true to request tiles instead of one big image</td>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;">serverType</td>
            <td style="padding:10px; border:1px solid #ddd;">'geoserver' to use its tiling conventions</td>
        </tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> If the map is blank, open the WMS GetCapabilities URL in a browser first to confirm the layer name.</p>
</div>
HTML;

echo $topic_11_16;
?>