<?php
// Topic 16.3: Convert CSV to Spatial Data
$topic_16_3 = <<<'HTML'
<p>A CSV file with longitude and latitude columns can be turned into a point layer.</p>

<h3>Learning goals</h3>
<ul>
    <li>Prepare a CSV for mapping</li>
    <li>Create points from X and Y</li>
    <li>Save the points as a layer</li>
</ul>

<h3>Visual Guide: CSV table to point layer</h3>
<img src="/images/Gemini_Generated_Image_5efa0fe6838f548a.png" alt="CSV table to point layer" style="width:100%; height:auto;">

<h3>Turning a table into points</h3>
<ol>
    <li>Prepare the CSV with a header row and numeric longitude and latitude columns (dots as decimals).</li>
    <li>Open Layer &gt; Add Layer &gt; Add Delimited Text Layer.</li>
    <li>Choose CSV as the file format and select Point coordinates.</li>
    <li>Set X field = longitude, Y field = latitude and Geometry CRS = EPSG:4326.</li>
    <li>Click Add: the points appear on the map.</li>
    <li>Make it permanent with right-click &gt; Export &gt; Save Features As (GeoPackage or shapefile).</li>
</ol>

<h3>What the CSV needs</h3>
<p>The file is a plain table, so a few columns decide how it becomes a map.</p>
<ul>
    <li>Header row: Gives each column a clear name.</li>
    <li>X field: Longitude, in decimal degrees.</li>
    <li>Y field: Latitude, in decimal degrees.</li>
    <li>Geometry CRS: EPSG:4326 for GPS coordinates.</li>
</ul>

<h3>Why points land in the wrong place</h3>
<p>Most CSV problems come from the order or the format of the numbers.</p>
<ul>
    <li>Use dots as decimals and keep the columns numeric, with no text or units.</li>
    <li>Points in the wrong ocean usually mean X and Y are swapped.</li>
</ul>

<h3>Saving and extending the table</h3>
<ul>
    <li><strong>Temporary layer:</strong> A delimited text layer is only a view of the file. Export it to GeoPackage or shapefile to keep the points.</li>
    <li><strong>Other coordinate columns:</strong> If the CSV holds projected coordinates, choose that CRS instead of EPSG:4326. Check the units before you load.</li>
    <li><strong>Next steps:</strong> Once the points exist, they can be joined to wards or buffered. This is how survey lists become analysis.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Points in the wrong ocean usually mean X and Y are swapped.</p>
</div>
HTML;
echo $topic_16_3;
?>
