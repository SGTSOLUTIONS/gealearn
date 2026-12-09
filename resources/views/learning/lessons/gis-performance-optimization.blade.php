<?php
// Topic 7.22: GIS Performance Optimization
$topic_7_22 = <<<'HTML'
<p>
    GIS performance optimization speeds up map rendering, spatial queries, and geoprocessing across large vector and raster datasets.
    Spatial indexes, pyramids/overviews, geometry simplification, and focused extents cut latency without losing analytical accuracy.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Measure before optimising</li>
    <li>Name five common speed-ups</li>
    <li>Use spatial indexes and pyramids</li>
    <li>Choose efficient data formats</li>
</ul>
<h3>Visual Guide: Tuning Spatial Data &amp; Queries</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Measure First</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Find slow layer or step first</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Index &amp; Pyramids</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Spatial index + overview pyramids</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Slim &amp; Cache</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Simplify, scale rules, tile cache</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Format &amp; Fields</div>
        <div style="padding: 6px; background: #fff; flex: 1;">GeoPackage/PostGIS + trim cols</div>
    </div>
</div>

<div style="margin: 15px 0; padding: 10px 14px; background: #f4f7fa; border-left: 4px solid #04AA6D; border-radius: 4px; font-family: monospace; font-size: 13px;">
    Measure Bottleneck First &rarr; Add Spatial Index &amp; Pyramids &rarr; Simplify / Scale Rules / Tile Cache &rarr; Use Fast Formats
</div>

<h3>Five Speed-Ups &amp; Measuring First</h3>
<p>
    Always measure first to pinpoint the slowest layer or operation before tuning.
    Five common speed-ups are spatial indexes, geometry simplification, raster pyramids, scale rules, and tile caches.
</p>

<h3>Indexes, Pyramids &amp; Data Formats</h3>
<p>
    Spatial indexes speed up queries and map drawing, while pyramids (including in COGs) accelerate zoomed-out display.
    Prefer GeoPackage or PostGIS over large shapefiles and keep only needed fields.
</p>



<h3>Optimization details</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Item</th>
            <th style="padding:10px; text-align:left;">Detail</th>
        </tr>
        <tr><td style="padding:10px;">Spatial Index &amp; Pyramids</td><td style="padding:10px;">Indexes speed up queries/draws; pyramids (including COG) speed up zoomed-out views</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Data Choices</td><td style="padding:10px;">Use GeoPackage or PostGIS instead of huge shapefiles and keep only needed fields</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Optimise the slowest thing first; one change often solves most of the delay.</p>
</div>
HTML;

echo $topic_7_22;
?>