<?php
// Topic 11.15: GeoServer Performance Optimization
$topic_11_15 = <<<'HTML'
<p>
    GeoServer performance optimization speeds up map rendering, spatial queries and tile delivery across large datasets.
    Spatial indexes, tile caches, simplified geometries and focused extents cut latency without losing accuracy.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Measure before optimising</li>
    <li>Name five common speed-ups</li>
    <li>Use indexes, caches and pyramids</li>
</ul>

<h3>Visual Guide: Tuning GeoServer</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Measure</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Find the slow layer</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Index</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Spatial + pyramid</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Cache</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Tile cache / GWC</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Slim</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Simplify + trim fields</div>
    </div>
</div>
<div style="margin: 15px 0; padding: 10px 14px; background: #f4f7fa; border-left: 4px solid #04AA6D; border-radius: 4px; font-family: monospace; font-size: 13px; text-align: center;">
    Measure Bottleneck &rarr; Add Indexes &amp; Pyramids &rarr; Enable Tile Caching &rarr; Simplify &amp; Trim Fields
</div>

<h3>Five speed-ups</h3>
<p>Always measure first to pinpoint the slowest layer or operation before tuning. Five common speed-ups are spatial indexes, geometry simplification, raster pyramids, scale rules and tile caches.</p>

<h3>Optimization details</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left; width:35%;">Item</th>
            <th style="padding:10px; text-align:left; width:65%;">Detail</th>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;">Spatial Index &amp; Pyramids</td>
            <td style="padding:10px; border:1px solid #ddd;">Indexes speed up queries/draws; pyramids (including COG) speed up zoomed-out views</td>
        </tr>
        <tr style="background:#f9fbfd;">
            <td style="padding:10px; border:1px solid #ddd;">Data Choices</td>
            <td style="padding:10px; border:1px solid #ddd;">Use GeoPackage or PostGIS instead of huge shapefiles and keep only needed fields</td>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;">Tile Caching</td>
            <td style="padding:10px; border:1px solid #ddd;">Enable GeoWebCache and seed popular zoom levels</td>
        </tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Optimise the slowest thing first; one change often solves most of the delay.</p>
</div>
HTML;

echo $topic_11_15;
?>