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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Input Files</div>
        <div style="padding: 6px; background: #fff; flex: 1;">.shp, .csv, .geojson, .gpkg</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Import Module</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Validate, reproject &amp; clean</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Staging &amp; Logs</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Review staging table &amp; error log</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Live Tables</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Copy verified data into DB</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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