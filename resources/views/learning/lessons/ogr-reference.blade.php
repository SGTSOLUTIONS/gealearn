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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Inspect layers, fields &amp; CRS</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Choose output format</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Set target CRS if needed</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Filter rows if needed</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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