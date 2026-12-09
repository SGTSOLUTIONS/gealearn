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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Inspect size, CRS and bands</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Convert to needed format</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Reproject to project CRS</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Check output file again</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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