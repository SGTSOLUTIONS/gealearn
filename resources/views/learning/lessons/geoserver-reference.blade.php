<?php
// Topic 15.11: GeoServer Reference
$topic_15_11 = <<<'HTML'
<p>
    GeoServer is an open-source map server that publishes data from PostGIS, shapefiles and rasters as web services.
    The admin page is at localhost port 8080 under /geoserver—change the default login at once.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Know the publishing steps</li>
    <li>Preview a layer</li>
    <li>Protect the server</li>
</ul>

<h3>Visual Guide: Publishing a Layer</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Create workspace to group data</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Add store connecting to data</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Publish layer, CRS &amp; bounds</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Attach style for colours/symbols</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Workspace &rarr; Store &rarr; Publish &rarr; Style &rarr; Test
</div>

<h3>GeoServer building blocks</h3>
<ul>
    <li><strong>Workspace:</strong> A namespace grouping related data.</li>
    <li><strong>Store:</strong> A connection to PostGIS, a shapefile or a GeoTIFF.</li>
    <li><strong>Layer:</strong> Published data with its CRS and bounding box.</li>
    <li><strong>Style:</strong> SLD or CSS rules for colour and symbols.</li>
</ul>

<h3>Speed & Security</h3>
<ul>
    <li><strong>Web admin access:</strong> Layers are offered through WMS, WFS, WCS and WMTS services.</li>
    <li><strong>Tile caching:</strong> GeoWebCache stores map tiles for layers that many users view. This reduces the load on the server.</li>
    <li><strong>Security rules:</strong> Restrict layers by role before exposing the server to the internet. Never leave the default password.</li>
    <li><strong>Layer Preview:</strong> It opens a layer in OpenLayers straight from the admin page. It is the quickest way to test a new layer.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Set the correct native CRS and compute bounding boxes when you publish a layer.</p>
</div>
HTML;

echo $topic_15_11;
?>