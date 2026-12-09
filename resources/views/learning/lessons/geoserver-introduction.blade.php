<?php
// Topic 11.1: GeoServer Introduction
$topic_11_1 = <<<'HTML'
<p>
    GeoServer is an open-source Java server that publishes spatial data as web services using open OGC standards.
    It sits between your data and your users: it reads data from stores, applies styles and publishes the result as standard web services.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Say what GeoServer is</li>
    <li>Name the services it offers</li>
    <li>Find the admin page and default login</li>
</ul>

<h3>Visual Guide: From Data to Clients</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #1565C0; color: #fff; padding: 6px; font-weight: bold;">Data</div>
        <div style="padding: 6px; background: #fff; flex: 1;">PostGIS, GPKG, GeoTIFF</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">GeoServer</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Stores, layers, styles</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Services</div>
        <div style="padding: 6px; background: #fff; flex: 1;">WMS, WFS, WCS, WMTS</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Clients</div>
        <div style="padding: 6px; background: #fff; flex: 1;">OpenLayers, QGIS</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Data &rarr; GeoServer &rarr; Services &rarr; Clients
</div>

<h3>Addresses to remember</h3>
<p>
    These addresses open the admin page, show the default login and ask the WMS what it offers, so they are the first things to try on a new server.
</p>
<div style="margin: 15px 0; padding: 10px 14px; background: #282A35; color: #fff; border-radius: 4px; font-family: monospace; font-size: 13px; overflow-x:auto;">
    # Web admin page<br>
    http://localhost:8080/geoserver/web<br><br>
    # Default login (change it!)<br>
    admin / geoserver<br><br>
    # Ask the WMS what it offers<br>
    http://localhost:8080/geoserver/wms?service=WMS&amp;request=GetCapabilities
</div>

<h3>What GeoServer offers</h3>
<p>
    GeoServer is a server, not a database: it reads data from its source and publishes it, and any OGC-aware client can use the services.
</p>
<ul>
    <li>It reads many vector and raster formats, publishes WMS, WFS and WCS, and serves tiles through GeoWebCache.</li>
    <li>It styles maps with SLD and offers a web admin page and a REST API; it is free and open source.</li>
    <li>The default address is http://localhost:8080/geoserver and the default login is admin / geoserver: change it right after installing.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Think of GeoServer as a translator between your data and the web.</p>
</div>
HTML;

echo $topic_11_1;
?>