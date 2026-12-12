<?php
// Topic 19.11: Common GIS Errors
$topic_19_11 = <<<'HTML'
<p>
    Frequent errors, their usual cause and the fix.
    Most errors are CRS errors: check the CRS first when layers do not line up or area looks wrong.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Spot the most common GIS errors</li>
    <li>Link each error to its usual cause</li>
    <li>Apply the matching fix</li>
</ul>

<h3>Visual Guide: Working from Error to Fix</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Describe symptom clearly</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Check CRS of every layer first</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Check geometry validity</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Check join key types &amp; spaces</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Symptom &rarr; CRS &rarr; Geometry &rarr; Join &rarr; Test
</div>

<h3>Four frequent errors</h3>
<ul>
    <li><strong>Layers do not line up:</strong> Different or missing CRS—reproject or assign the right CRS.</li>
    <li><strong>Area looks wrong:</strong> Measured in degrees—reproject to a projected CRS.</li>
    <li><strong>Invalid geometry:</strong> Self-crossing rings—run Fix Geometries (ST_MakeValid).</li>
    <li><strong>Join has no matches:</strong> Key data types or spelling differ—clean and align the join key.</li>
</ul>

<h3>Two more errors to know</h3>
<ul>
    <li><strong>Points in the wrong place:</strong> Usually indicate swapped longitude and latitude values or an incorrect CRS.</li>
    <li><strong>Shapefile failing to open:</strong> Happens when a required sidecar file (.shx, .dbf or .prj) is missing.</li>
</ul>

<h3>Preventing errors early</h3>
<ul>
    <li><strong>Check on import:</strong> Look at the CRS, feature count and fields as soon as data is added.</li>
    <li><strong>Validate:</strong> Run Fix Geometries before overlay tools.</li>
    <li><strong>Keep notes:</strong> Writing down each fix helps you spot patterns.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Most errors are CRS errors: check the CRS first.</p>
</div>
HTML;

echo $topic_19_11;
?>