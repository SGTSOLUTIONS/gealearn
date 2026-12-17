<?php
// CRS Topic 14: On-the-Fly Reprojection
$crs_14 = <<<'HTML'
<p>
    On-the-fly reprojection temporarily transforms mixed-CRS layers on the map canvas so they display together. The underlying files on disk keep their original CRSs even when they appear aligned on screen. Always verify layer CRSs and tool behavior before running measurements or spatial geoprocessing.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain on-the-fly reprojection</li>
    <li>Recognise its limitations during analysis</li>
</ul>

<h3>Visual Guide: Display Rendering vs. Underlying Files</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Mixed Sources</div>
        <div class="gx-body">Roads 4326; Buildings &amp; Wards 32644</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Canvas Display</div>
        <div class="gx-body">On-the-fly visual alignment</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Disk Files</div>
        <div class="gx-body">Original CRSs remain unchanged</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Before Tools</div>
        <div class="gx-body">Verify CRS &amp; tool behavior</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Visual alignment on screen &ne; shared CRS on disk &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">Road: EPSG:4326</div>
    <div class="gx-chip">Building: EPSG:32644</div>
    <div class="gx-chip">Ward: EPSG:32644</div>
</div>

<h3>Important points</h3>
<ul>
    <li>QGIS transforms mixed-CRS layers temporarily for on-screen rendering without modifying the underlying files on disk.</li>
    <li>Before running measurements or geoprocessing tools, check that the CRS is appropriate and that the tool handles transformations properly.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> A map that looks aligned on screen is not proof that the files share a CRS &mdash; always verify before running spatial tools.</p>
</div>
HTML;

echo $crs_14;
?>