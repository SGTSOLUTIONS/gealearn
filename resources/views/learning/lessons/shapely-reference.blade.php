<?php
// Topic 15.6: Shapely Reference
$topic_15_6 = <<<'HTML'
<p>
    Shapely creates and tests geometries such as points, lines and polygons. It works in flat geometry and knows nothing about coordinate systems.
    Shapely is the geometry engine behind GeoPandas. Learning it first makes GeoPandas easier to follow.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Create basic geometries</li>
    <li>Test relationships between shapes</li>
    <li>Know why units matter</li>
</ul>

<h3>Visual Guide: Testing Two Shapes</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Create point &amp; polygon</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Measure area &amp; length</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Test if polygon contains point</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Make buffer &amp; find intersection</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Create &rarr; Measure &rarr; Test &rarr; Buffer &rarr; Intersect
</div>

<h3>Main Shapely features</h3>
<ul>
    <li>Shapes are built from coordinates as <code>Point</code>, <code>LineString</code> and <code>Polygon</code> objects.</li>
    <li>They can be buffered at a set distance and tested with spatial predicates (<code>contains</code>, <code>within</code>, <code>intersects</code>).</li>
    <li>They can be combined or cut with <code>intersection</code> and <code>union</code>.</li>
</ul>

<h3>CRS-agnostic & Validity</h3>
<ul>
    <li><strong>CRS-agnostic coordinates:</strong> Shapely has no CRS, so results are in the units of the coordinates. A buffer on latitude and longitude values is in degrees, not metres, so project the data first.</li>
    <li><strong>Validity:</strong> A shape can be tested for errors such as a self-crossing ring. A repair function can often fix it.</li>
    <li><strong>WKT and GeoJSON:</strong> Shapes can be converted to text for storage or exchange. They can also be read back from text.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Shapely has no CRS: if you need metres, reproject with PyProj or GeoPandas first.</p>
</div>
HTML;

echo $topic_15_6;
?>