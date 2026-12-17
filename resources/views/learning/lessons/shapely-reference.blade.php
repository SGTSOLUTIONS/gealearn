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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Create point &amp; polygon</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Measure area &amp; length</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Test if polygon contains point</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Make buffer &amp; find intersection</div>
    </div>
</div>
<div class="gx-caption">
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