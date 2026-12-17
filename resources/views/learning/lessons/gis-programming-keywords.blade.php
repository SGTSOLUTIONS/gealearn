<?php
// Topic 19.9: GIS Programming Keywords
$topic_19_9 = <<<'HTML'
<p>
    Library objects and functions that appear most often in Python GIS scripts.
    Print the CRS and the feature count after every step of a script to catch errors early.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the main Python GIS libraries</li>
    <li>Explain how GeoPandas builds on them</li>
    <li>Read the common function names</li>
</ul>

<h3>Visual Guide: Reading a Python GIS Script</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Spot GeoDataFrame table</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Find read_file / to_file</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Check to_crs vs. set_crs</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Look for sjoin, overlay, dissolve</div>
    </div>
</div>
<div class="gx-caption">
    GeoDataFrame &rarr; IO &rarr; CRS &rarr; Analysis
</div>

<h3>The Python GIS stack</h3>
<ul>
    <li><strong>GeoPandas:</strong> Provides the GeoDataFrame (a pandas table plus geometry).</li>
    <li><strong>Shapely:</strong> Handles Point, LineString, Polygon, buffer and union.</li>
    <li><strong>Fiona / Pyogrio:</strong> Read and write vector files.</li>
    <li><strong>Rasterio:</strong> Opens rasters and reads bands as arrays.</li>
</ul>

<h3>Reprojecting safely in code</h3>
<ul>
    <li><strong>to_crs:</strong> Mathematically transforms coordinates into a new CRS.</li>
    <li><strong>set_crs:</strong> Only attaches a CRS label to an unlabelled layer without moving coordinates.</li>
</ul>

<h3>Under the libraries</h3>
<ul>
    <li><strong>GDAL/OGR/PROJ:</strong> C and C++ engines that read formats and convert coordinates for most GIS software.</li>
    <li><strong>PyProj:</strong> Handles coordinate systems and transformations in Python.</li>
    <li><strong>NumPy:</strong> Holds raster arrays so you can calculate on whole grids at once.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Print the CRS and the feature count after every step of a script.</p>
</div>
HTML;

echo $topic_19_9;
?>