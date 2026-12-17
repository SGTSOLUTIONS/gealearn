<?php
// Topic 15.3: GDAL Reference
$topic_15_3 = <<<'HTML'
<p>
    GDAL is the core library for reading, writing and converting raster data, and many GIS programs use it behind the scenes.
    It supports over 150 formats, such as GeoTIFF, JPEG2000 and NetCDF.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Say what GDAL does</li>
    <li>Name its main tools</li>
    <li>Check a file after conversion</li>
</ul>

<h3>Visual Guide: Converting and Checking a Raster</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Inspect size, CRS and bands</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Convert to needed format</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Reproject to project CRS</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Check output file again</div>
    </div>
</div>
<div class="gx-caption">
    Inspect &rarr; Convert &rarr; Reproject &rarr; Check
</div>

<h3>Main GDAL tools</h3>
<ul>
    <li><code>gdalinfo</code> shows size, CRS, bands and statistics.</li>
    <li><code>gdal_translate</code> converts formats and clips a raster.</li>
    <li><code>gdalwarp</code> reprojects and mosaics rasters.</li>
    <li><code>gdaldem</code> makes slope, aspect and hillshade from a DEM.</li>
</ul>

<h3>Raster scope & processing options</h3>
<ul>
    <li><strong>Raster scope:</strong> GDAL handles rasters, and its vector side is called OGR.</li>
    <li><code>gdalcalc.py</code>: Raster maths on one or more bands, such as an index made from two bands.</li>
    <li><code>gdal_polygonize.py</code>: Turns a classified raster into vector polygons. The result can be saved as a shapefile or GeoPackage.</li>
    <li><strong>Compression:</strong> Adding a compress option to GeoTIFF outputs saves disk space. DEFLATE is a common choice.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Put repeated commands in a script to process many files in one run.</p>
</div>
HTML;

echo $topic_15_3;
?>