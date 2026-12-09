<?php
// Topic 11.12: Web Map Tile Service (WMTS)
$topic_11_12 = <<<'HTML'
<p>
    WMTS serves small pre-cut map tiles from a fixed grid, which makes busy web maps fast.
    The browser asks for many small tiles from a fixed grid and assembles them into the map, and stored tiles make repeat requests fast.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Write a GetTile request</li>
    <li>Explain tile matrix sets</li>
    <li>Choose WMTS or WMS</li>
</ul>

<h3>Visual Guide: How a Tiled Map is Built</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #1565C0; color: #fff; padding: 6px; font-weight: bold;">Zoom level</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Tilematrix</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Tile grid</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Row and column</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Cache</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Stored tile</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Browser</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Assembles the map</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Zoom &rarr; Grid &rarr; Cache &rarr; Browser
</div>

<h3>A GetTile request</h3>
<p>GetTile asks for one tile by its zoom level, row and column in a named grid, and returns that single image.</p>
<div style="margin: 15px 0; padding: 10px 14px; background: #282A35; color: #fff; border-radius: 4px; font-family: monospace; font-size: 13px; overflow-x:auto;">
    http://localhost:8080/geoserver/gwc/service/wmts<br>
    ?service=WMTS&amp;version=1.0.0&amp;request=GetTile<br>
    &amp;layer=city:wards<br>
    &amp;tilematrixset=EPSG:900913<br>
    &amp;tilematrix=EPSG:900913:12<br>
    &amp;tilerow=1800&amp;tilecol=2900&amp;format=image/png
</div>

<h3>Key ideas</h3>
<ul>
    <li>A tile matrix set defines the zoom levels, tile size and origin; default grids are EPSG:4326 and EPSG:900913; the endpoint is /geoserver/gwc/service/wmts.</li>
    <li>Use WMTS for busy public maps and WMS for custom extents, sizes and styles; truncate or reseed the cache after data or style changes.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use WMTS for background layers and WMS when you need a custom view.</p>
</div>
HTML;

echo $topic_11_12;
?>