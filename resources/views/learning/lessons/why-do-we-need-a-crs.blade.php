<?php
// CRS Topic 2: Why Do We Need a CRS?
$crs_2 = <<<'HTML'
<p>
    A CRS bridges the curved Earth and flat maps so spatial data displays in its true position. It keeps multi-source layers aligned and supports accurate distance, area, and overlay analysis. Without compatible CRSs, roads, buildings, and boundaries can shift or fail to match.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain why maps need a CRS</li>
    <li>List the six uses of a CRS</li>
    <li>Describe how layers line up</li>
</ul>

<h3>Visual Guide: Why Every Map Needs a CRS</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 True Position</div>
        <div class="gx-body">Find exact feature locations on Earth</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Layer Overlay</div>
        <div class="gx-body">Roads, buildings &amp; wards align</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Measure Space</div>
        <div class="gx-body">Compute distances &amp; parcel areas</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Analysis &amp; Mix</div>
        <div class="gx-body">Reliable spatial tools &amp; varied sources</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Curved globe to flat map &rarr; Compatible CRSs line up layers &rarr; Accurate distance, area &amp; analysis &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">Road Network</div>
    <div class="gx-chip">Building Locations</div>
    <div class="gx-chip">Ward Boundaries</div>
</div>

<h3>Six reasons we need a CRS</h3>
<ul>
    <li>Identify the correct location of geographical features.</li>
    <li>Display different GIS layers in the correct position.</li>
    <li>Calculate distances between locations.</li>
    <li>Calculate the area of land parcels.</li>
    <li>Perform accurate spatial analysis.</li>
    <li>Combine data collected from different sources.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Compatible coordinate systems are what allow roads, buildings, and ward boundaries to sit on top of each other accurately.</p>
</div>
HTML;

echo $crs_2;
?>