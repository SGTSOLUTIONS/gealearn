<?php
// Topic 15.16: WMS Reference
$topic_15_16 = <<<'HTML'
<p>
    Web Map Service (WMS) is an OGC standard for serving georeferenced map images over the internet.
    The server generates a map image (PNG, JPEG) for a specific geographic bounding box and returns it to the client.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Write a GetMap request URL</li>
    <li>Understand the main WMS requests</li>
    <li>Differentiate WMS from WFS</li>
</ul>

<h3>Visual Guide: WMS Request Cycle</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Client</div>
        <div class="gx-body">Sends GetMap request</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Server</div>
        <div class="gx-body">Renders the map</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Image</div>
        <div class="gx-body">Returns PNG/JPEG</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Client Display</div>
        <div class="gx-body">Shows the map</div>
    </div>
</div>
<div class="gx-caption">
    Request &rarr; Render &rarr; Image &rarr; Display
</div>

<h3>Main WMS Requests</h3>
<ul>
    <li><strong>GetCapabilities:</strong> Asks the server for metadata—what layers are available, what CRS they support, and what formats they can output.</li>
    <li><strong>GetMap:</strong> The core request. Requires parameters like <code>LAYERS</code>, <code>BBOX</code>, <code>WIDTH</code>, <code>HEIGHT</code>, <code>SRS</code> (or <code>CRS</code>), and <code>FORMAT</code>.</li>
    <li><strong>GetFeatureInfo:</strong> Optional request to query attributes of a specific pixel on the map image (like clicking a feature).</li>
    <li><strong>GetLegendGraphic:</strong> Requests the legend image for a specific layer.</li>
</ul>

<h3>Important Parameters</h3>
<ul>
    <li><strong>Version:</strong> The WMS version (e.g., 1.1.1 or 1.3.0). Note that 1.3.0 uses <code>CRS</code> instead of <code>SRS</code> and changes the axis order for EPSG:4326.</li>
    <li><strong>Transparent:</strong> Set to <code>TRUE</code> to allow layers to overlap seamlessly (requires PNG format).</li>
    <li><strong>Styles:</strong> Requests specific SLD styles for the layers.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always request WMS in a projected coordinate system (like EPSG:3857) for web maps to ensure the image renders without distortion.</p>
</div>
HTML;

echo $topic_15_16;
?>