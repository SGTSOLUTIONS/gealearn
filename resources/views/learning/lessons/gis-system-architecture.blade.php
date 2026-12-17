<?php
// Topic 14.3: GIS System Architecture
$topic_14_3 = <<<'HTML'
<p>
    System architecture shows the main parts of the GIS and how they connect.
    Each layer talks only to the next one; the browser never reaches the database directly.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Separate presentation, application and data layers cleanly</li>
    <li>Enforce indirect database access through the application layer</li>
    <li>Select open standards (OGC services, GeoJSON) for interoperability</li>
</ul>

<h3>Visual Guide: Three-Layer GIS Architecture</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Presentation</div>
        <div class="gx-body">Web map, mobile app &amp; admin dashboard</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Application</div>
        <div class="gx-body">API routes, login roles &amp; analysis tools</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Data Layer</div>
        <div class="gx-body">PostGIS DB, files &amp; WMS/WFS map server</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Open Standards</div>
        <div class="gx-body">OGC &amp; GeoJSON; browser never hits DB</div>
    </div>
</div>
<div class="gx-caption">
    Presentation &rarr; Application &rarr; Data &rarr; Standards
</div>

<h3>Layer Responsibilities</h3>
<ul>
    <li><strong>Presentation layer:</strong> The web map in a browser, mobile field app and admin dashboard forms used directly by people.</li>
    <li><strong>Application layer:</strong> The server-side API routes, login roles, business rules and spatial analysis tools.</li>
    <li><strong>Data layer:</strong> The PostGIS spatial database, file storage (rasters, documents) and WMS/WFS map services.</li>
    <li><strong>Open standards:</strong> Prefer open standards (OGC services, GeoJSON) so parts can be replaced later. Draw the architecture early and update it when the design changes.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Keep the first architecture simple; add parts only when a requirement needs them.</p>
</div>
HTML;

echo $topic_14_3;
?>