<?php
// Topic 19.7: Spatial Analysis Functions
$topic_19_7 = <<<'HTML'
<p>
    The main spatial relationships and measurements, with the PostGIS function that tests each one.
    Use ST_DWithin instead of ST_Distance in a WHERE clause: it can use the spatial index.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the main spatial relationships</li>
    <li>Match each one to its PostGIS function</li>
    <li>Use distance and measure functions correctly</li>
</ul>

<h3>Visual Guide: Testing a Spatial Relationship</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Decide spatial test to perform</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Pick matching relationship</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Call PostGIS function (ST_*)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Use ST_DWithin for index speed</div>
    </div>
</div>
<div class="gx-caption">
    Test &rarr; Relationship &rarr; Function &rarr; Index
</div>

<h3>Spatial relationships</h3>
<ul>
    <li><strong>ST_Intersects:</strong> Tests whether shapes share any space.</li>
    <li><strong>ST_Contains / ST_Within:</strong> Tests whether one lies completely inside the other. They are the same relationship seen from opposite sides.</li>
    <li><strong>ST_Touches:</strong> Checks shared boundaries without overlapping interiors.</li>
    <li><strong>ST_Overlaps:</strong> Checks partial interior intersection.</li>
    <li><strong>ST_Disjoint:</strong> Share no space at all.</li>
</ul>

<h3>Distance and measurement</h3>
<ul>
    <li><strong>ST_DWithin:</strong> Tests whether features lie within a given distance while leveraging the spatial index.</li>
    <li><strong>ST_Area, ST_Length, ST_Perimeter:</strong> Return measurements in the units of the SRID.</li>
    <li><strong>Units:</strong> Measure area in a projected CRS, or the result will be in degrees.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use ST_DWithin instead of ST_Distance in a WHERE clause: it can use the spatial index.</p>
</div>
HTML;

echo $topic_19_7;
?>