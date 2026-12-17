<?php
// Topic 19.5: GIS File Format Reference
$topic_19_5 = <<<'HTML'
<p>
    Common GIS file formats, what each one holds and when to use it.
    GeoPackage is the modern choice for storage (one file holds many layers), and GeoJSON is the standard for web sharing.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the common vector, raster and table formats</li>
    <li>Say which files make up a shapefile</li>
    <li>Choose a format for storage or the web</li>
</ul>

<h3>Visual Guide: Choosing a File Format</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Identify vector, raster or table</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">New storage &rarr; GeoPackage (.gpkg)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Web sharing &rarr; GeoJSON (.geojson)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Imagery/DEM &rarr; GeoTIFF (.tif)</div>
    </div>
</div>
<div class="gx-caption">
    Identify &rarr; Storage &rarr; Web &rarr; Imagery
</div>

<h3>Common formats at a glance</h3>
<ul>
    <li><strong>Shapefile (.shp):</strong> Stores vector data across multiple files with field names limited to 10 characters.</li>
    <li><strong>GeoPackage (.gpkg):</strong> Holds both vector and raster layers in one file.</li>
    <li><strong>GeoJSON (.geojson):</strong> A plain-text web format in WGS 84.</li>
    <li><strong>GeoTIFF (.tif):</strong> A georeferenced raster for imagery and DEMs.</li>
</ul>

<h3>Other formats you will meet</h3>
<ul>
    <li><strong>KML and KMZ:</strong> Google Earth display formats (KMZ is the zipped archive).</li>
    <li><strong>CSV:</strong> A plain text table that requires X and Y coordinate columns to be loaded as points.</li>
</ul>

<h3>Why GeoPackage is the modern choice</h3>
<ul>
    <li><strong>One file:</strong> A single SQLite file holds many layers, so nothing gets separated or lost.</li>
    <li><strong>Fewer limits:</strong> Long field names and several geometry types are allowed.</li>
    <li><strong>Shapefile parts:</strong> The .shp, .shx, .dbf and .prj files must always stay together.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Prefer GeoPackage for storage and GeoJSON for the web.</p>
</div>
HTML;

echo $topic_19_5;
?>