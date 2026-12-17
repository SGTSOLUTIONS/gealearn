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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Models</div>
        <div class="gx-body">glTF / GLB (web), OBJ, FBX</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 City and BIM</div>
        <div class="gx-body">CityGML (LODs), IFC (BIM)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Point Clouds</div>
        <div class="gx-body">LAS / LAZ (LiDAR), E57</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Streaming</div>
        <div class="gx-body">3D Tiles, I3S, Quantized-mesh</div>
    </div>
</div>
<div class="gx-caption">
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