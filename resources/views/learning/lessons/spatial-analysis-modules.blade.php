<?php
// Topic 14.11: Spatial Analysis Modules
$topic_14_11 = <<<'HTML'
<p>
    Analysis modules package common GIS operations so users can run them without writing code.
    Provide clear parameter prompts, explicit measurement units and a well-structured result layer.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Expose buffer, intersect, spatial join and nearest tools to users</li>
    <li>Define clear parameter inputs, units and output layers</li>
    <li>Execute heavy spatial operations asynchronously with progress tracking</li>
</ul>

<h3>Visual Guide: Core Spatial Analysis Tools</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Buffer</div>
        <div class="gx-body">Find features within 500 m</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Intersect</div>
        <div class="gx-body">Combine parcels with flood zones</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Spatial Join</div>
        <div class="gx-body">Count or sum features per ward</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Nearest</div>
        <div class="gx-body">Locate closest school or hospital</div>
    </div>
</div>
<div class="gx-caption">
    Buffer &rarr; Intersect &rarr; Join &rarr; Nearest
</div>

<h3>Background execution</h3>
<ul>
    <li><strong>Buffer and intersect:</strong> Buffer finds what lies within a specified distance of a feature (such as 500 m around a hospital), while intersect / overlay combines layers, such as parcels with flood zones.</li>
    <li><strong>Spatial join and nearest:</strong> Spatial join counts or sums features inside each ward, and nearest locates the closest school, hospital or pipe.</li>
    <li><strong>Background execution:</strong> Run slow or large-area analyses as background jobs and show progress indicators so the interface remains responsive.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Test each analysis tool on a small area where you know the right answer.</p>
</div>
HTML;

echo $topic_14_11;
?>