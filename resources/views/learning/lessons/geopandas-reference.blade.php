<?php
// Topic 15.5: GeoPandas Reference
$topic_15_5 = <<<'HTML'
<p>
    GeoPandas adds geometry to pandas tables, so spatial data can be analysed in Python in a few readable lines.
    A GeoDataFrame is a pandas table with a special geometry column. Normal pandas tools work too, such as filtering and grouping.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain a GeoDataFrame</li>
    <li>Read and reproject a layer</li>
    <li>Join and summarise layers</li>
</ul>

<h3>Visual Guide: Analysing a Layer in Python</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Read file into GeoDataFrame</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Check CRS &amp; first rows</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Reproject to projected CRS</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Calculate area or spatial join</div>
    </div>
</div>
<div class="gx-caption">
    Read &rarr; Check &rarr; Reproject &rarr; Analyse
</div>

<h3>Key GeoPandas functions</h3>
<ul>
    <li><code>read_file</code> opens shapefile, GeoJSON, GeoPackage and more.</li>
    <li><code>to_crs</code> reprojects the GeoDataFrame.</li>
    <li><code>sjoin</code> joins two layers by location.</li>
    <li><code>overlay</code> and <code>dissolve</code> cut layers together or merge features by an attribute.</li>
</ul>

<h3>Notebooks & Installation</h3>
<ul>
    <li><strong>Interactive maps:</strong> A quick interactive map can be shown in a notebook with the <code>explore</code> method. This helps to check results visually.</li>
    <li><strong>Batch processing:</strong> The same steps can be repeated over many files in a loop. This saves hours of manual work.</li>
    <li><strong>Installation:</strong> Install it with pip or conda. It relies on Shapely, Pyogrio or Fiona, and PyProj.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always print the CRS and first rows right after reading a file.</p>
</div>
HTML;

echo $topic_15_5;
?>