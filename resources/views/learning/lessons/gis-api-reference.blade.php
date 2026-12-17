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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Decide display, query or download</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Map picture &rarr; WMS or WMTS</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Query / edit vectors &rarr; WFS</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Raster cell values &rarr; WCS</div>
    </div>
</div>
<div class="gx-caption">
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