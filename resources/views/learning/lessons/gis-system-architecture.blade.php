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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Presentation</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Web map, mobile app &amp; admin dashboard</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Application</div>
        <div style="padding: 6px; background: #fff; flex: 1;">API routes, login roles &amp; analysis tools</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Data Layer</div>
        <div style="padding: 6px; background: #fff; flex: 1;">PostGIS DB, files &amp; WMS/WFS map server</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Open Standards</div>
        <div style="padding: 6px; background: #fff; flex: 1;">OGC &amp; GeoJSON; browser never hits DB</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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