<?php
// Topic 15.12: OpenLayers Reference
$topic_15_12 = <<<'HTML'
<p>
    OpenLayers is a powerful JavaScript library for web maps, suited to projects with many data sources and projections.
    A web map combines a Map and View (the container, centre, zoom and projection), Tile layers (raster tiles such as OSM, WMS and XYZ), Vector layers (drawing vector features) and formats such as GeoJSON.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the main parts of a map</li>
    <li>Add a WMS layer</li>
    <li>Know the default projection</li>
</ul>

<h3>Visual Guide: Showing a Layer in OpenLayers</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Create map &amp; page container</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Add a base map layer</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Set centre &amp; zoom of view</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Add custom WMS / GeoJSON layer</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Container &rarr; Base Map &rarr; View &rarr; Custom Layer &rarr; Test
</div>

<h3>Main OpenLayers parts</h3>
<ul>
    <li><strong>Map and View:</strong> The container, centre, zoom and projection. The default projection is EPSG:3857 (Web Mercator).</li>
    <li><strong>Tile layers:</strong> Raster tiles such as OSM, WMS and XYZ.</li>
    <li><strong>Vector layers:</strong> Drawing vector features.</li>
    <li><strong>Formats:</strong> GeoJSON and TopoJSON are commonly used to read vector data.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always match the map's view projection with the layer's source projection, or the features will not appear in the right place.</p>
</div>
HTML;

echo $topic_15_12;
?>