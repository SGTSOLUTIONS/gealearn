<?php
// Topic 12.4: 3D Data Formats
$topic_12_4 = <<<'HTML'
<p>
    3D data comes in several formats, each built for a different job: single models, city and building models, point clouds and web streaming.
    glTF and its binary form GLB are the modern standard for web 3D. OBJ and FBX are widely used by design and modelling software and are often converted to glTF.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Match 3D data formats to models, cities, point clouds and streaming</li>
    <li>Explain why glTF/GLB and 3D Tiles are preferred for the web</li>
    <li>Identify terrain elevation formats</li>
</ul>

<h3>Visual Guide: 3D Data Format Families</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Models</div>
        <div style="padding: 6px; background: #fff; flex: 1;">glTF / GLB (web), OBJ, FBX</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 City and BIM</div>
        <div style="padding: 6px; background: #fff; flex: 1;">CityGML (LODs), IFC (BIM)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Point Clouds</div>
        <div style="padding: 6px; background: #fff; flex: 1;">LAS / LAZ (LiDAR), E57</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Streaming</div>
        <div style="padding: 6px; background: #fff; flex: 1;">3D Tiles, I3S, Quantized-mesh</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Models &rarr; City/BIM &rarr; Point Clouds &rarr; Streaming
</div>

<h3>City, Point Clouds & Streaming</h3>
<ul>
    <li><strong>City and building data:</strong> CityGML stores city objects with meaning and levels of detail (LOD). IFC comes from BIM, the design of buildings, and holds rooms, walls and equipment.</li>
    <li><strong>Point clouds:</strong> LAS and its compressed form LAZ store LiDAR and photogrammetry points with X, Y, Z and often colour or class. E57 is common for terrestrial laser scanners.</li>
    <li><strong>Streaming and terrain:</strong> 3D Tiles and I3S split large scenes into tiles for the web. Terrain comes as DEM rasters such as GeoTIFF, or as quantized-mesh tiles that Cesium can stream. Rule of thumb: author in glTF or CityGML, then convert to 3D Tiles for the web.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use glTF for single models and 3D Tiles for whole cities. Convert once and keep the source files safe.</p>
</div>
HTML;

echo $topic_12_4;
?>