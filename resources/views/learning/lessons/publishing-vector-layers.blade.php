<?php
// Topic 11.4: Publishing Vector Layers
$topic_11_4 = <<<'HTML'
<p>
    Publishing turns a vector dataset in a store into a layer that clients can request through the web services.
    Publishing is a short sequence of steps in the web admin page, and each step ends with a check before the layer goes live.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Publish a vector layer</li>
    <li>Check native and declared CRS</li>
    <li>Upload a shapefile with the REST API</li>
</ul>

<h3>Visual Guide: Four Steps to a Published Layer</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #1565C0; color: #fff; padding: 6px; font-weight: bold;">1 Add store</div>
        <div style="padding: 6px; background: #fff; flex: 1;">File or database</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Publish</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Choose the layer</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Check</div>
        <div style="padding: 6px; background: #fff; flex: 1;">CRS, bounds, style</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Preview</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Layer Preview</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Add store &rarr; Publish &rarr; Check settings &rarr; Preview
</div>

<h3>Uploading with the REST API</h3>
<p>The REST API can upload a zipped shapefile and publish it in one request, which is useful for scripts and for repeated uploads.</p>
<div style="margin: 15px 0; padding: 10px 14px; background: #282A35; color: #fff; border-radius: 4px; font-family: monospace; font-size: 13px; overflow-x:auto;">
    # Upload a zipped shapefile with the REST API<br>
    GS=http://localhost:8080/geoserver/rest<br>
    curl -u admin:geoserver -XPUT \<br>
    &nbsp;&nbsp;-H "Content-type: application/zip" \<br>
    &nbsp;&nbsp;--data-binary @wards.zip \<br>
    &nbsp;&nbsp;$GS/workspaces/city/datastores/wards/file.shp
</div>

<h3>Layer settings</h3>
<ul>
    <li>Publish with Data > Layers > Add a new layer, or the REST API; check the result with Data > Layer Preview.</li>
    <li>Native CRS is how data is stored; declared CRS is what GeoServer tells clients; use Compute from data for the bounding boxes.</li>
    <li>Keep only the attributes you need; GeoPackage and PostGIS handle large and edited data best.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always open Layer Preview first; if it works there, the layer itself is fine.</p>
</div>
HTML;

echo $topic_11_4;
?>