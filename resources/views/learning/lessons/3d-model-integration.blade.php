<?php
// Topic 12.12: 3D Model Integration
$topic_12_12 = <<<'HTML'
<p>
    3D model integration places models such as buildings, trees or equipment at the right position, direction and size on the globe.
    glTF and its binary form GLB are the modern standard for web 3D. OBJ and FBX are widely used by design and modelling software and are often converted to glTF.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Prepare glTF/GLB models with proper scale and base origin</li>
    <li>Position models using longitude, latitude and terrain height</li>
    <li>Configure heading, pitch, roll and instancing</li>
</ul>

<h3>Visual Guide: Placing a Model on the Terrain</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Format &amp; Origin</div>
        <div class="gx-body">glTF / GLB with origin at base</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Position</div>
        <div class="gx-body">fromDegrees(lon, lat, h)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Orientation</div>
        <div class="gx-body">heading, pitch, roll</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Scale &amp; Copies</div>
        <div class="gx-body">Scale = 1 m; instancing for trees</div>
    </div>
</div>
<div class="gx-caption">
    Format &rarr; Position &rarr; Orientation &rarr; Scale
</div>

<h3>Placing a Model on the Terrain</h3>
<ul>
    <li><strong>Format:</strong> glTF/GLB models with proper scale and base origin. Scale should be set to 1m to match the globe's real-world scale.</li>
    <li><strong>Position:</strong> Position models using longitude, latitude and terrain height (fromDegrees).</li>
    <li><strong>Orientation:</strong> Configure heading, pitch, roll to make the model face the right direction and sit flat on the ground.</li>
    <li><strong>Scale &amp; Copies:</strong> Use instancing for many copies (e.g., trees) to save memory.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always place the model's origin at its base in your 3D software before export. It prevents floating or sunken models.</p>
</div>
HTML;

echo $topic_12_12;
?>