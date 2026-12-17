<?php
// CRS Topic 8: Map Projections and Distortion
$crs_8 = <<<'HTML'
<p>
    A map projection mathematically converts curved Earth coordinates onto a flat two-dimensional surface. Flattening the Earth always introduces distortion across shape, distance, area, and direction. Choose projections (conformal, equal-area, equidistant, or compromise) based on your analysis goal.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Identify projection families</li>
    <li>Explain the four types of distortion</li>
</ul>

<h3>Visual Guide: Projection Families &amp; Preserved Properties</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Cylindrical</div>
        <div class="gx-body">Mercator, Transverse Mercator</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Conic</div>
        <div class="gx-body">Lambert Conformal, Albers</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Azimuthal</div>
        <div class="gx-body">Planar projections from a point</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Four Distortions</div>
        <div class="gx-body">Shape, distance, area, direction</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Three geometric families &rarr; Choose property matching analytical task &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">Conformal = Local Angles/Shapes</div>
    <div class="gx-chip">Equal-Area = True Land Size</div>
    <div class="gx-chip">Equidistant &amp; Compromise</div>
</div>

<h3>Projection properties</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Projection Property</th>
            <th style="padding:10px; text-align:left;">What It Preserves</th>
            <th style="padding:10px; text-align:left;">Common Examples</th>
        </tr>
        <tr><td style="padding:10px;">Conformal</td><td style="padding:10px;">Local angles and feature shapes</td><td style="padding:10px;">Mercator, Transverse Mercator (UTM), Lambert Conformal Conic</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Equal-Area</td><td style="padding:10px;">True relative size and land area</td><td style="padding:10px;">Albers Equal-Area Conic, Lambert Azimuthal Equal-Area, Mollweide</td></tr>
        <tr><td style="padding:10px;">Equidistant</td><td style="padding:10px;">True distances from a central point or line</td><td style="padding:10px;">Azimuthal Equidistant, Plate Carr&eacute;e (along meridians)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Compromise</td><td style="padding:10px;">Balanced, low overall visual distortion</td><td style="padding:10px;">Robinson, Winkel Tripel</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> No flat map preserves shape, area, distance, and direction simultaneously &mdash; always select the projection property that matches your analytical task.</p>
</div>
HTML;

echo $crs_8;
?>