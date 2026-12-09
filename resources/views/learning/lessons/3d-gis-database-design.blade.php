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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 2D Footprint</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Polygon geometry</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Height Attributes</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Base height + roof height</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 3D Geometry</div>
        <div style="padding: 6px; background: #fff; flex: 1;">PolyhedralSurface / TIN</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 3D Index</div>
        <div style="padding: 6px; background: #fff; flex: 1;">GiST / BRIN spatial index</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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