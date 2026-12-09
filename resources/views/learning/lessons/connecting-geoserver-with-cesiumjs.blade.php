<?php
// Topic 11.17: Connecting GeoServer with CesiumJS
$topic_11_17 = <<<'HTML'
<p>
    CesiumJS is a JavaScript library for 3D globes and can display GeoServer layers on a virtual Earth.
    You connect it by adding a WebMapTileServiceImageryProvider pointing at a GeoServer WMTS endpoint.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Add a WMTS layer to CesiumJS</li>
    <li>Choose a tile matrix set</li>
    <li>Handle coordinates and heights</li>
</ul>

<h3>Visual Guide: The Connection Path</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #1565C0; color: #fff; padding: 6px; font-weight: bold;">CesiumJS</div>
        <div style="padding: 6px; background: #fff; flex: 1;">3D globe view</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Provider</div>
        <div style="padding: 6px; background: #fff; flex: 1;">WMTS imagery provider</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">GeoServer</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Serves WMTS tiles</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Globe</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Tiles draped on Earth</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Cesium &rarr; Provider &rarr; GeoServer &rarr; Globe
</div>

<h3>Adding a WMTS layer</h3>
<div style="margin: 15px 0; padding: 10px 14px; background: #282A35; color: #fff; border-radius: 4px; font-family: monospace; font-size: 13px; overflow-x:auto;">
    const viewer = new Cesium.Viewer('cesiumContainer');<br>
    const provider = new Cesium.WebMapTileServiceImageryProvider({<br>
    &nbsp;&nbsp;url: 'http://localhost:8080/geoserver/gwc/service/wmts',<br>
    &nbsp;&nbsp;layer: 'city:wards',<br>
    &nbsp;&nbsp;style: '',<br>
    &nbsp;&nbsp;format: 'image/png',<br>
    &nbsp;&nbsp;tileMatrixSetID: 'EPSG:900913'<br>
    });<br>
    viewer.imageryLayers.addImageryProvider(provider);
</div>

<h3>Key notes</h3>
<ul>
    <li>Use the GWC WMTS endpoint (/geoserver/gwc/service/wmts) and a tile matrix set such as EPSG:900913 for the standard globe projection.</li>
    <li>CesiumJS uses Web Mercator by default; layers in another CRS must be reprojected or served as WMS.</li>
    <li>Add terrain or vector datasets separately; WMTS is imagery only.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Start with a cached WMTS layer so the 3D globe loads quickly on first view.</p>
</div>
HTML;

echo $topic_11_17;
?>