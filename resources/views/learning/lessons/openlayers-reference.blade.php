<?php
// Topic 15.12: OpenLayers Reference
$topic_15_12 = <<<'HTML'
<p>
    OpenLayers is a powerful JavaScript library for web maps, suited to projects with many data sources and projections.
    A web map combines a Map and View (the container, centre, zoom and projection), Tile layers (raster tiles such as OSM, WMS and XYZ), Vector layers (drawing vector features) and formats such as GeoJSON.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the main parts of a map</li>
    <li>Add a WMS layer</li>
    <li>Know the default projection</li>
</ul>

<h3>Visual Guide: Showing a Layer in OpenLayers</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Create map &amp; page container</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Add a base map layer</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Set centre &amp; zoom of view</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Add custom WMS / GeoJSON layer</div>
    </div>
</div>
<div class="gx-caption">
    Container &rarr; Base Map &rarr; View &rarr; Custom Layer &rarr; Test
</div>

<h3>Main OpenLayers parts</h3>
<ul>
    <li><strong>Map and View:</strong> The container, centre, zoom and projection. The default projection is EPSG:3857 (Web Mercator).</li>
    <li><strong>Tile layers:</strong> Raster tiles such as OSM, WMS and XYZ.</li>
    <li><strong>Vector layers:</strong> Drawing vector features.</li>
    <li><strong>Formats:</strong> GeoJSON and TopoJSON are commonly used to read vector data.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always match the map's view projection with the layer's source projection, or the features will not appear in the right place.</p>
</div>
HTML;

echo $topic_15_12;
?>