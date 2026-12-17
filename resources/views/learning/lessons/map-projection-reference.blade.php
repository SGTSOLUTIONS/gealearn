<?php
// Topic 19.4: Map Projection Reference
$topic_19_4 = <<<'HTML'
<p>
    A projection flattens the curved Earth onto a plane, and every projection distorts something. Know what each one keeps.
    No flat map preserves everything: conformal keeps shape and angles, equal-area keeps area, and equidistant keeps distance from chosen points.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the three projection families</li>
    <li>Match a projection to what it keeps</li>
    <li>Choose a projection for your task</li>
</ul>

<h3>Visual Guide: Choosing a Projection</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Decide property: shape, area, dist.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Check size of study area</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Shape/angles &rarr; Mercator</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Area comparison &rarr; Albers</div>
    </div>
</div>
<div class="gx-caption">
    Property &rarr; Area &rarr; Shape &rarr; Area &rarr; Distance
</div>

<h3>Three families of projection</h3>
<ul>
    <li><strong>Cylindrical:</strong> Mercator, keeping shape and angles.</li>
    <li><strong>Conic:</strong> Albers and Lambert, keeping area or shape.</li>
    <li><strong>Azimuthal:</strong> Polar and equidistant, true from the centre.</li>
    <li><strong>Transverse Mercator:</strong> UTM, accurate within narrow zones.</li>
</ul>

<h3>What each property keeps</h3>
<p>
    The developable surface gives each family its name. Distortion grows away from the centre or standard lines.
</p>

<h3>Everyday projection choices</h3>
<ul>
    <li><strong>Web Mercator:</strong> Used for web map tiles. It enlarges areas far from the equator.</li>
    <li><strong>UTM:</strong> Six-degree wide zones in metres, which suits large-scale local mapping.</li>
    <li><strong>Equal-area maps:</strong> Use them for density and area comparisons so sizes are shown fairly.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> For a city-scale project use the local UTM zone or the national grid.</p>
</div>
HTML;

echo $topic_19_4;
?>