<?php
// Topic 15.4: OGR Reference
$topic_15_4 = <<<'HTML'
<p>
    OGR is the vector half of GDAL. It reads, converts, filters and reprojects vector data such as shapefiles and GeoJSON.
    OGR reads and writes Shapefile, GeoJSON, GeoPackage, KML, CSV and PostGIS.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Inspect a vector file</li>
    <li>Convert between formats</li>
    <li>Filter and reproject data</li>
</ul>

<h3>Visual Guide: Converting a Shapefile</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Inspect layers, fields &amp; CRS</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Choose output format</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Set target CRS if needed</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Filter rows if needed</div>
    </div>
</div>
<div class="gx-caption">
    Inspect &rarr; Format &rarr; Reproject &rarr; Filter &rarr; Check
</div>

<h3>Main OGR tools</h3>
<ul>
    <li><code>ogrinfo</code> lists the layers, fields and extent of a file.</li>
    <li><code>ogr2ogr</code> converts, reprojects and filters vector data using <code>-where</code> or <code>-sql</code> options to select rows and target CRS flags to reproject while converting.</li>
    <li><strong>Python access:</strong> The same library can be used from Python through the OGR bindings. This helps when a task needs a loop over many files.</li>
</ul>

<h3>Output formats & Loading Data</h3>
<ul>
    <li><strong>Choosing an output format:</strong> GeoPackage is a good default because it holds many layers in one file. Shapefile is common but has limits.</li>
    <li><strong>Overwrite and append:</strong> You can replace a layer or add rows to an existing one. Check the choice first to avoid losing data.</li>
    <li><strong>Database loading:</strong> <code>ogr2ogr</code> can load data straight into a PostGIS database.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Run ogrinfo with the summary option on any new file first to see its CRS, fields and feature count.</p>
</div>
HTML;

echo $topic_15_4;
?>