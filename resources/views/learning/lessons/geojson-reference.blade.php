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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 FeatureCollection</div>
        <div class="gx-body">The root wrapper object</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Features</div>
        <div class="gx-body">Array of individual items</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Geometry</div>
        <div class="gx-body">Point, LineString, Polygon</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Properties</div>
        <div class="gx-body">Key-value attribute data</div>
    </div>
</div>
<div class="gx-caption">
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