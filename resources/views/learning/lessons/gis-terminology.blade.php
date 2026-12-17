<?php
// Topic 19.1: GIS Terminology
$topic_19_1 = <<<'HTML'
<p>
    Core terms used throughout GIS. Learn how a map, layer, feature and attribute fit together.
    A map shows many layers at once, while a layer holds just one kind of feature.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the core GIS terms</li>
    <li>Explain how a map is built from layers</li>
    <li>Tell geometry from attributes</li>
</ul>

<h3>Visual Guide: Using the Terms in Order</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Start with the map on screen</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Break map into layers</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Inspect one feature (e.g. ward)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Separate geometry &amp; attributes</div>
    </div>
</div>
<div class="gx-caption">
    Map &rarr; Layer &rarr; Feature &rarr; Attributes
</div>

<h3>Core terms at a glance</h3>
<ul>
    <li><strong>Feature:</strong> One real-world object such as a road or a ward.</li>
    <li><strong>Layer:</strong> A set of features of one kind.</li>
    <li><strong>Attribute:</strong> A fact about a feature stored in a table field.</li>
    <li><strong>Basemap:</strong> A background map placed under your own layers.</li>
    <li><strong>GIS:</strong> A system to capture, store, analyse and display geographic data.</li>
    <li><strong>Spatial database:</strong> Stores geometry and attributes together in one place.</li>
</ul>

<h3>Learning the terms in pairs</h3>
<p>
    Terms are easier to remember when learned side by side: <strong>feature and layer</strong> represent one object and the group it belongs to, while <strong>geometry and attribute</strong> represent the spatial shape and the descriptive facts about it.
</p>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Learn the terms in pairs: feature and layer, vector and raster, geometry and attribute.</p>
</div>
HTML;

echo $topic_19_1;
?>