<?php
// Topic 12.7: Globe and Terrain Visualization
$topic_12_7 = <<<'HTML'
<p>
    The Cesium globe is a 3D model of the Earth. Imagery layers are draped over a terrain mesh made from elevation data.
    The terrain provider streams elevation as a 3D mesh. Cesium World Terrain is the default, and you can host your own quantized-mesh terrain for a project area.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Stack imagery layers over a terrain mesh</li>
    <li>Configure global or custom terrain providers</li>
    <li>Drape vectors and clamp objects to the ground</li>
</ul>

<h3>Visual Guide: Building the 3D Globe</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Terrain Provider</div>
        <div class="gx-body">Elevation as a 3D mesh</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Imagery Layer</div>
        <div class="gx-body">Satellite photos or map tiles</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Draping</div>
        <div class="gx-body">Roads &amp; vectors follow hills</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Visual Settings</div>
        <div class="gx-body">Lighting, atmosphere, depth test</div>
    </div>
</div>
<div class="gx-caption">
    Terrain &rarr; Imagery &rarr; Draping &rarr; Settings
</div>

<h3>Imagery layers & Draping</h3>
<ul>
    <li><strong>Imagery layers:</strong> Imagery comes from satellite photos or map services such as WMS, WMTS or XYZ tiles. Several layers can be stacked, with opacity set for each one.</li>
    <li><strong>Draping:</strong> Imagery and vector layers are draped onto the terrain surface so that roads and boundaries follow hills. Objects can be clamped to the ground or placed at a set height.</li>
    <li><strong>Visual settings:</strong> Settings such as lighting, atmosphere and depth testing change realism. Terrain exaggeration makes small relief easier to see but should be stated on the map.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Turn on depth testing against terrain so that objects below the surface are hidden correctly.</p>
</div>
HTML;

echo $topic_12_7;
?>