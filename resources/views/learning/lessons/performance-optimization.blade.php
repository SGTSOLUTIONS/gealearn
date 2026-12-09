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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Database</div>
        <div style="padding: 6px; background: #fff; flex: 1;">GIST indexes, limit results</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Server</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Cache API responses, pagination</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Network</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Minify code, compress data</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Frontend</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Vector tiles, simplify geometries</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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