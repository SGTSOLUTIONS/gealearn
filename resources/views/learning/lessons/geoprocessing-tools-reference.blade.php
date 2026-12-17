<?php
// Topic 19.6: Geoprocessing Tools Reference
$topic_19_6 = <<<'HTML'
<p>
    The geoprocessing tools used most often, grouped by what they do.
    Name the question first (what is inside, near, or common to both?), then choose the tool.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Group tools by what they do</li>
    <li>Tell the four overlay tools apart</li>
    <li>Pick a tool by naming the question first</li>
</ul>

<h3>Visual Guide: Choosing a Geoprocessing Tool</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Write question in one line</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Pick group: extract, overlay, prox.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Check same CRS &amp; valid geom</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Run tool to new output layer</div>
    </div>
</div>
<div class="gx-caption">
    Question &rarr; Group &rarr; Check &rarr; Run &rarr; Verify
</div>

<h3>Tool groups</h3>
<ul>
    <li><strong>Extract:</strong> Clip, Select by Location, Extract by Attribute.</li>
    <li><strong>Overlay:</strong> Intersection, Union, Difference, Symmetrical Difference.</li>
    <li><strong>Proximity:</strong> Buffer, Nearest Neighbour, Distance Matrix, Service Area.</li>
    <li><strong>Generalise:</strong> Dissolve, Merge, Simplify, Aggregate.</li>
</ul>

<h3>Overlay operations in plain words</h3>
<ul>
    <li><strong>Intersection:</strong> Keeps A and B.</li>
    <li><strong>Union:</strong> Keeps A or B.</li>
    <li><strong>Difference:</strong> Keeps A but not B.</li>
    <li><strong>Symmetrical Difference:</strong> Keeps A or B, but not both.</li>
</ul>

<h3>Management and raster tools</h3>
<ul>
    <li><strong>Management:</strong> Reproject, Fix Geometries, Join Attributes by Location and Add Field.</li>
    <li><strong>Raster:</strong> Raster Calculator, Reclassify, Zonal Statistics, Slope and Aspect.</li>
    <li><strong>Order of work:</strong> Fix geometries and reproject first, then analyse.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Name the question first (what is inside, near, or common to both?), then choose the tool.</p>
</div>
HTML;

echo $topic_19_6;
?>