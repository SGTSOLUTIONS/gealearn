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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Create workspace to group data</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Add store connecting to data</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Publish layer, CRS &amp; bounds</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Attach style for colours/symbols</div>
    </div>
</div>
<div class="gx-caption">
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