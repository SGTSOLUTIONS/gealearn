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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Client</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Sends GetMap request</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Server</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Renders the map</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Image</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Returns PNG/JPEG</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Client Display</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Shows the map</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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