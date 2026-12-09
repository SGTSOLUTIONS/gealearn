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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Read file into GeoDataFrame</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Check CRS &amp; first rows</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Reproject to projected CRS</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Calculate area or spatial join</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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