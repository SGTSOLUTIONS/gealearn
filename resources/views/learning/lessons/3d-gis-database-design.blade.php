<?php
// Topic 12.13: 3D GIS Database Design
$topic_12_13 = <<<'HTML'
<p>
    A 3D GIS database design extends standard spatial databases by storing geometry with a Z-dimension and tracking complex 3D relationships.
    It requires careful schema planning using data types that support volumes, solids, and surfaces, while maintaining vertical accuracy and indexing.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Choose appropriate 3D geometry types</li>
    <li>Design tables for buildings and terrain</li>
    <li>Index 3D spatial data effectively</li>
</ul>

<h3>Visual Guide: 3D Database Structure</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 2D Footprint</div>
        <div class="gx-body">Polygon geometry</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Height Attributes</div>
        <div class="gx-body">Base height + roof height</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 3D Geometry</div>
        <div class="gx-body">PolyhedralSurface / TIN</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 3D Index</div>
        <div class="gx-body">GiST / BRIN spatial index</div>
    </div>
</div>
<div class="gx-caption">
    Footprint &rarr; Height &rarr; Geometry &rarr; Index
</div>

<h3>Design choices</h3>
<ul>
    <li><strong>PostGIS Support:</strong> PostGIS supports 3D geometry types such as <code>POINT Z</code>, <code>LINESTRING Z</code>, and <code>POLYGON Z</code>, as well as advanced formats like <code>POLYHEDRALSURFACE Z</code> and <code>TIN</code> for true 3D models.</li>
    <li><strong>Schema separation:</strong> Keep 2D footprints and 3D geometry in separate tables or views. Use base heights and extrusion heights as standard attributes rather than hardcoding 3D shapes unless necessary.</li>
    <li><strong>Indexes:</strong> Standard 2D GiST indexes are often enough for footprints; for true volumetric queries, 3D-aware indexes or bounding box columns are needed.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> If you just need extruded buildings, store a 2D footprint with a height attribute and extrude it on the fly in Cesium or QGIS. It saves massive storage space.</p>
</div>
HTML;

echo $topic_12_13;
?>