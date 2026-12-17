<?php
// Topic 19.11: Common GIS Errors
$topic_19_11 = <<<'HTML'
<p>
    Frequent errors, their usual cause and the fix.
    Most errors are CRS errors: check the CRS first when layers do not line up or area looks wrong.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Spot the most common GIS errors</li>
    <li>Link each error to its usual cause</li>
    <li>Apply the matching fix</li>
</ul>

<h3>Visual Guide: Working from Error to Fix</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Describe symptom clearly</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Check CRS of every layer first</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Check geometry validity</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Check join key types &amp; spaces</div>
    </div>
</div>
<div class="gx-caption">
    Symptom &rarr; CRS &rarr; Geometry &rarr; Join &rarr; Test
</div>

<h3>Four frequent errors</h3>
<ul>
    <li><strong>Layers do not line up:</strong> Different or missing CRS—reproject or assign the right CRS.</li>
    <li><strong>Area looks wrong:</strong> Measured in degrees—reproject to a projected CRS.</li>
    <li><strong>Invalid geometry:</strong> Self-crossing rings—run Fix Geometries (ST_MakeValid).</li>
    <li><strong>Join has no matches:</strong> Key data types or spelling differ—clean and align the join key.</li>
</ul>

<h3>Two more errors to know</h3>
<ul>
    <li><strong>Points in the wrong place:</strong> Usually indicate swapped longitude and latitude values or an incorrect CRS.</li>
    <li><strong>Shapefile failing to open:</strong> Happens when a required sidecar file (.shx, .dbf or .prj) is missing.</li>
</ul>

<h3>Preventing errors early</h3>
<ul>
    <li><strong>Check on import:</strong> Look at the CRS, feature count and fields as soon as data is added.</li>
    <li><strong>Validate:</strong> Run Fix Geometries before overlay tools.</li>
    <li><strong>Keep notes:</strong> Writing down each fix helps you spot patterns.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Most errors are CRS errors: check the CRS first.</p>
</div>
HTML;

echo $topic_19_11;
?>