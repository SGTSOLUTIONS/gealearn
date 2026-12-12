<?php
// Topic 19.10: GIS API Reference
$topic_19_10 = <<<'HTML'
<p>
    Web services and APIs used to read and publish geographic data.
    Use WMS or WMTS to display, WFS to query and edit features, and WCS to download raw raster values.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the main OGC web services</li>
    <li>Say which service returns images, features or tiles</li>
    <li>Describe a REST and GeoJSON API</li>
</ul>

<h3>Visual Guide: Choosing a Web Service</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Decide display, query or download</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Map picture &rarr; WMS or WMTS</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Query / edit vectors &rarr; WFS</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Raster cell values &rarr; WCS</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Display &rarr; Image &rarr; Vectors &rarr; Raster
</div>

<h3>OGC web services</h3>
<ul>
    <li><strong>WMS (Web Map Service):</strong> Returns rendered map images.</li>
    <li><strong>WFS (Web Feature Service):</strong> Returns vector features.</li>
    <li><strong>WCS (Web Coverage Service):</strong> Returns raw raster values.</li>
    <li><strong>WMTS (Web Map Tile Service):</strong> Serves pre-rendered map tiles.</li>
</ul>

<h3>Display or query</h3>
<ul>
    <li><strong>WMS and WMTS:</strong> Built for visual display (with WMTS tiles delivering the fastest performance).</li>
    <li><strong>WFS and WFS-T:</strong> Return real vector features, and WFS-T enables transactional editing.</li>
</ul>

<h3>Modern APIs and status codes</h3>
<ul>
    <li><strong>OGC API - Features:</strong> A modern REST-style API for vector data that returns GeoJSON.</li>
    <li><strong>REST and GeoJSON:</strong> The usual pattern for custom APIs in web GIS apps.</li>
    <li><strong>Status codes:</strong> 200 means success, 401 and 403 mean access problems, and 404 means not found.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use WMS or WMTS to display, WFS to query and edit features.</p>
</div>
HTML;

echo $topic_19_10;
?>