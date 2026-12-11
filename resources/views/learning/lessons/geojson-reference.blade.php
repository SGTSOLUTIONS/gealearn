<?php
// Topic 15.15: GeoJSON Reference
$topic_15_15 = <<<'HTML'
<p>
    GeoJSON is an open standard format designed for representing simple geographical features, along with their non-spatial attributes.
    It is based on JSON and is the most common format for exchanging vector data on the web.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Understand the structure of a GeoJSON object</li>
    <li>Identify geometry types (Point, LineString, Polygon)</li>
    <li>Read feature properties and coordinate arrays</li>
</ul>

<h3>Visual Guide: GeoJSON Structure</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 FeatureCollection</div>
        <div style="padding: 6px; background: #fff; flex: 1;">The root wrapper object</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Features</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Array of individual items</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Geometry</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Point, LineString, Polygon</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Properties</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Key-value attribute data</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Collection &rarr; Feature &rarr; Geometry &rarr; Properties
</div>

<h3>Geometry Types & Coordinates</h3>
<ul>
    <li><strong>Coordinates:</strong> GeoJSON uses the WGS84 datum (EPSG:4326) with longitude first, then latitude. Heights can be added as a third value.</li>
    <li><strong>Point:</strong> <code>"coordinates": [lon, lat]</code></li>
    <li><strong>LineString:</strong> <code>"coordinates": [[lon, lat], [lon, lat]]</code></li>
    <li><strong>Polygon:</strong> An array of linear rings. The first ring is the exterior; others are holes. The first and last coordinate must be identical to close the ring.</li>
</ul>

<h3>Rules and Best Practices</h3>
<ul>
    <li><strong>Right-Hand Rule:</strong> Exterior rings should be counterclockwise; holes should be clockwise.</li>
    <li><strong>No CRS object:</strong> In standard GeoJSON (RFC 7946), the CRS is always WGS84. Do not use custom projections in standard GeoJSON.</li>
    <li><strong>File Size:</strong> Because it is text-based, GeoJSON can get very large. Simplify geometries or use TopoJSON for web applications.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use an online tool like geojson.io to quickly draw, edit, and validate your GeoJSON features.</p>
</div>
HTML;

echo $topic_15_15;
?>