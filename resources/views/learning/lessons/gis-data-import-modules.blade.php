<?php
// Topic 14.10: GIS Data Import Modules
$topic_14_10 = <<<'HTML'
<p>
    An import module loads outside data (shapefiles, CSV, GeoJSON) into the project database safely and repeatably.
    Load records first into a staging table, review the results, and keep rejected rows in an error log with the failure reason before copying valid rows to the live table.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Validate incoming spatial files, attributes and CRS</li>
    <li>Stage imported records before promoting them to live tables</li>
    <li>Maintain audit trails and error logs for rejected rows</li>
</ul>

<h3>Visual Guide: Safe Data Import Pipeline</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Input Files</div>
        <div class="gx-body">.shp, .csv, .geojson, .gpkg</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Import Module</div>
        <div class="gx-body">Validate, reproject &amp; clean</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Staging &amp; Logs</div>
        <div class="gx-body">Review staging table &amp; error log</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Live Tables</div>
        <div class="gx-body">Copy verified data into DB</div>
    </div>
</div>
<div class="gx-caption">
    Input &rarr; Module &rarr; Staging &rarr; Live Tables
</div>

<h3>Validation & Provenance</h3>
<ul>
    <li><strong>Accepted formats:</strong> Support common GIS and tabular formats: shapefile (.shp), GeoPackage (.gpkg), GeoJSON (.geojson), CSV (.csv) and KML.</li>
    <li><strong>Validation and reprojection:</strong> Check required fields, geometry validity and duplicate IDs, and reproject incoming layers to the project CRS during import.</li>
    <li><strong>Import provenance:</strong> Record the source, date and user of every import so data lineage remains traceable.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Never import straight into live tables; use a staging table first.</p>
</div>
HTML;

echo $topic_14_10;
?>