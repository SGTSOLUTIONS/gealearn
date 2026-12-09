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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Terrain Provider</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Elevation as a 3D mesh</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Imagery Layer</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Satellite photos or map tiles</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Draping</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Roads &amp; vectors follow hills</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Visual Settings</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Lighting, atmosphere, depth test</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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