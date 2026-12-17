<?php
// Topic 14.17: Performance Optimization
$topic_14_17 = <<<'HTML'
<p>
    Performance optimization ensures the GIS application responds quickly and handles multiple users smoothly.
    Optimize at every level: the database, the server application, and the frontend map rendering.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Optimize spatial database queries and indexes</li>
    <li>Implement caching strategies for map tiles and API responses</li>
    <li>Reduce frontend payload sizes and render times</li>
</ul>

<h3>Visual Guide: Optimization Targets</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Database</div>
        <div class="gx-body">GIST indexes, limit results</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Server</div>
        <div class="gx-body">Cache API responses, pagination</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Network</div>
        <div class="gx-body">Minify code, compress data</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Frontend</div>
        <div class="gx-body">Vector tiles, simplify geometries</div>
    </div>
</div>
<div class="gx-caption">
    DB &rarr; Server &rarr; Network &rarr; Frontend
</div>

<h3>Optimization Techniques</h3>
<ul>
    <li><strong>Database:</strong> Ensure spatial indexes (GIST) are present. Use <code>ST_Simplify</code> to reduce geometry complexity before sending to the web.</li>
    <li><strong>Server:</strong> Cache common, slow queries. Implement pagination for large feature collections.</li>
    <li><strong>Frontend:</strong> Use vector tiles (MVT) instead of raw GeoJSON for large datasets. Load layers only when they are visible in the map view.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Profile your database queries first; slow spatial queries are often the biggest bottleneck.</p>
</div>
HTML;

echo $topic_14_17;
?>