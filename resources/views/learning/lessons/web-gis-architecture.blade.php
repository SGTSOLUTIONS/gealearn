<?php
// Topic 7.20: Web GIS Architecture
$topic_7_20 = <<<'HTML'
<p>
    Web GIS architecture delivers maps, spatial layers, and geoprocessing over HTTP using client-server and cloud services.
    Standardized protocols and tiled caches let browsers and apps query and render spatial data smoothly at scale.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the four tiers</li>
    <li>Describe what each tier does</li>
    <li>Follow a map request</li>
    <li>Protect the database</li>
</ul>
<h3>Visual Guide: Web GIS Four-Tier Flow</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Client</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Leaflet, OpenLayers, web/app</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Web Server</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Nginx, Node, Django, PHP APIs</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Map Server</div>
        <div style="padding: 6px; background: #fff; flex: 1;">GeoServer, MapServer (OGC)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Database</div>
        <div style="padding: 6px; background: #fff; flex: 1;">PostGIS spatial store (private)</div>
    </div>
</div>
<div style="margin: 15px 0; padding: 10px 14px; background: #f4f7fa; border-left: 4px solid #04AA6D; border-radius: 4px; font-family: monospace; font-size: 13px;">
    Client (Browser/App) &rarr; Web Server (APIs/Auth) &rarr; Map Server (WMS/WFS/WMTS) &rarr; Spatial DB (PostGIS) &amp; Return
</div>

<h3>The Four Tiers &amp; Map Request Flow</h3>
<p>
    A four-tier stack separates the client, web server, map server, and spatial database so each part can scale and be secured.
    Map tile requests travel from browser to web server to map server to database, with responses returning right to left.
</p>

<h3>Design &amp; Database Security</h3>
<p>
    Independent tiers let you scale or replace components cleanly while cached tiles speed up map delivery.
    Keep the database off the public internet and expose only the web and map servers.
</p>



<h3>Four tiers at a glance</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Tier</th>
            <th style="padding:10px; text-align:left;">Role</th>
        </tr>
        <tr><td style="padding:10px;">Client &amp; Web Server</td><td style="padding:10px;">Browser/app map UI; web server handles APIs, routing, and security</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Map Server &amp; Database</td><td style="padding:10px;">Serves WMS/WFS/WMTS from PostGIS spatial tables and queries</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Keep the database off the public internet; expose only the web and map servers.</p>
</div>
HTML;

echo $topic_7_20;
?>