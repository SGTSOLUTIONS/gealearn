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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Format &amp; Origin</div>
        <div style="padding: 6px; background: #fff; flex: 1;">glTF / GLB with origin at base</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Position</div>
        <div style="padding: 6px; background: #fff; flex: 1;">fromDegrees(lon, lat, h)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Orientation</div>
        <div style="padding: 6px; background: #fff; flex: 1;">heading, pitch, roll</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Scale &amp; Copies</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Scale = 1 m; instancing for trees</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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