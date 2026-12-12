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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Spot GeoDataFrame table</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Find read_file / to_file</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Check to_crs vs. set_crs</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Look for sjoin, overlay, dissolve</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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