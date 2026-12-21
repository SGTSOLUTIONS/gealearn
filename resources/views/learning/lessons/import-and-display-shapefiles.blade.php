<?php
// Topic 16.2: Import and Display Shapefiles
$topic_16_2 = <<<'HTML'
<p>A shapefile is a set of files that together hold one layer. Load it, check it and read its attributes while keeping all companion files in the same folder.</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the files of a shapefile</li>
    <li>Load and zoom to a layer</li>
    <li>Check the CRS and attributes</li>
</ul>

<h2>Visual Guide: One shapefile = four files</h2>
<img src="/images/Gemini_Generated_Image_afd9ad51a6f38a15.png" alt="Shapefile visual guide" style="width: 100%; height: auto; display: block;">

<h3>Loading a shapefile</h3>
<ol>
    <li>Keep all parts together in one folder: .shp, .shx, .dbf and .prj.</li>
    <li>Open Layer &gt; Add Layer &gt; Add Vector Layer and choose the .shp file, or drag it onto the canvas.</li>
    <li>Right-click the layer and choose Zoom to Layer(s) to see the whole dataset.</li>
    <li>Check the CRS with right-click &gt; Layer CRS; it comes from the .prj file.</li>
    <li>Open the attribute table (F6) and check the fields and a few rows.</li>
    <li>Use the Identify tool (Ctrl+Shift+I) to click a feature and read its values.</li>
</ol>

<h3>The files of a shapefile</h3>
<p>One shapefile is really a group of files that must stay together.</p>
<ul>
    <li><strong>.shp:</strong> Holds the shapes.</li>
    <li><strong>.shx:</strong> The index that links shapes to rows.</li>
    <li><strong>.dbf:</strong> The attribute table.</li>
    <li><strong>.prj:</strong> The coordinate reference system.</li>
</ul>

<h3>Fixing a layer in the wrong place</h3>
<p>A layer that lands far away is almost always a coordinate system problem.</p>
<ul>
    <li>The CRS comes from the .prj file, so check that it is present and correct.</li>
    <li>Assign the correct CRS to the layer first, and reproject it only afterwards.</li>
</ul>

<h3>Formats, field names and alternatives</h3>
<ul>
    <li><strong>Shapefile limits:</strong> Field names are cut to 10 characters and one file holds one geometry type. GeoPackage avoids these limits.</li>
    <li><strong>Zoom to Layer:</strong> It fits the map window to the whole dataset. It is the quickest way to see whether the data loaded at all.</li>
    <li><strong>Identify tool:</strong> It shows the values of the feature you click. Use it to confirm that the map and the table agree.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> If the layer lands in the wrong place, the .prj file is probably missing or wrong.</p>
</div>
HTML;
echo $topic_16_2;
?>
