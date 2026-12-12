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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Identify vector, raster or table</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">New storage &rarr; GeoPackage (.gpkg)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Web sharing &rarr; GeoJSON (.geojson)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Imagery/DEM &rarr; GeoTIFF (.tif)</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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