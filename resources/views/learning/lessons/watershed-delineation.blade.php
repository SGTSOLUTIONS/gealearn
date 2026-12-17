<?php
// Topic 7.8: Watershed Delineation
$topic_7_8 = <<<'HTML'
<p>
    A watershed is the area that drains to a chosen outlet. It is derived from flow direction and flow accumulation.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Describe the five delineation steps</li>
    <li>Define watershed and pour point</li>
    <li>Explain why the pour point is snapped</li>
    <li>Name uses of watersheds</li>
</ul>

<h3>Visual Guide: Five-Step Watershed Delineation</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Fill Sinks</div>
        <div class="gx-body">Remove pits in the input DEM</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Flow Dir.</div>
        <div class="gx-body">Steepest downhill neighbour per cell</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Accumulation</div>
        <div class="gx-body">Upstream cell count identifies streams</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Pour Point</div>
        <div class="gx-body">Choose outlet &amp; snap to high flow cell</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Delineate</div>
        <div class="gx-body">Extract basin bounded by ridge lines</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Flow path &amp; accumulation &rarr; Snap outlet to stream cell &rarr; Ridge lines form basin boundary &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">Unsnapped = Tiny Basin Risk</div>
    <div class="gx-chip">Ridge Lines = Divide</div>
    <div class="gx-chip">Floods, Water Supply &amp; Erosion</div>
</div>

<h3>Watershed terms</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Term</th>
            <th style="padding:10px; text-align:left;">Meaning</th>
        </tr>
        <tr><td style="padding:10px;">Watershed</td><td style="padding:10px;">Land area where all water drains to one outlet (also catchment or basin)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Pour point</td><td style="padding:10px;">The outlet you choose; the watershed is everything that drains to it</td></tr>
        <tr><td style="padding:10px;">Boundary</td><td style="padding:10px;">Ridge lines: the highest ground around the basin</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Snapping</td><td style="padding:10px;">The pour point must sit on a high-accumulation stream cell, otherwise the basin comes out tiny</td></tr>
    </table>
</div>

<h3>Uses</h3>
<ul>
    <li>Flood studies, water supply, erosion control and planning.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Check the result by overlaying known rivers: the stream should lie inside the basin.</p>
</div>
HTML;

echo $topic_7_8;
?>   