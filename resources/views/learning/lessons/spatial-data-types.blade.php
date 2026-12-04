<?php
// Topic 9.18: Spatial Data Types
$topic_9_18 = <<<'HTML'
<p>PostGIS provides spatial data types: geometry and geography. Geometry types include POINT, LINESTRING, POLYGON and their MULTI and COLLECTION variants. Each geometry has a type and an SRID.</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the spatial data types</li>
    <li>Choose a type for a feature</li>
    <li>Read a geometry type declaration</li>
    <li>Understand MULTI and COLLECTION types</li>
</ul>

<h3>Visual Guide: Common spatial types</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">POINT</div>
        <div style="padding: 6px; background: #fff; flex: 1;">A single location, e.g. a school.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">LINESTRING</div>
        <div style="padding: 6px; background: #fff; flex: 1;">A line, e.g. a road.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">POLYGON</div>
        <div style="padding: 6px; background: #fff; flex: 1;">An area, e.g. a ward.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">MULTI / COLLECTION</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Several shapes in one row.</div>
    </div>
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- spatial_types.sql</div>
    <div><span style="color:#569cd6;">CREATE TABLE</span> roads (</div>
    <div>&nbsp;&nbsp;road_id <span style="color:#4ec9b0;">SERIAL</span> <span style="color:#569cd6;">PRIMARY KEY</span>,</div>
    <div>&nbsp;&nbsp;name <span style="color:#4ec9b0;">TEXT</span>,</div>
    <div>&nbsp;&nbsp;geom <span style="color:#4ec9b0;">GEOMETRY</span>(LineString, 4326)</div>
    <div>);</div>
</div>

<h3>Type notes</h3>
<ul>
    <li><strong>Geometry</strong> types store coordinates in a chosen SRID; <strong>Geography</strong> types use lon/lat and measure on the spheroid.</li>
    <li>Use POINT for single features, LINESTRING for linear features, POLYGON for areas, and MULTI* when a row contains several parts.</li>
    <li>Always declare both the type and the SRID in the column, e.g. <code>GEOMETRY(Polygon, 4326)</code>.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Pick the simplest type that fits; storing a whole country as one MULTIPOLYGON can be slow to query.</p>
</div>
HTML;
echo $topic_9_18;
?>