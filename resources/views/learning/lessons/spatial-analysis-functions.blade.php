<?php
// Topic 19.7: Spatial Analysis Functions
$topic_19_7 = <<<'HTML'
<p>
    The main spatial relationships and measurements, with the PostGIS function that tests each one.
    Use ST_DWithin instead of ST_Distance in a WHERE clause: it can use the spatial index.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the main spatial relationships</li>
    <li>Match each one to its PostGIS function</li>
    <li>Use distance and measure functions correctly</li>
</ul>

<h3>Visual Guide: Testing a Spatial Relationship</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Decide spatial test to perform</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Pick matching relationship</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Call PostGIS function (ST_*)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Use ST_DWithin for index speed</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Test &rarr; Relationship &rarr; Function &rarr; Index
</div>

<h3>Spatial relationships</h3>
<ul>
    <li><strong>ST_Intersects:</strong> Tests whether shapes share any space.</li>
    <li><strong>ST_Contains / ST_Within:</strong> Tests whether one lies completely inside the other. They are the same relationship seen from opposite sides.</li>
    <li><strong>ST_Touches:</strong> Checks shared boundaries without overlapping interiors.</li>
    <li><strong>ST_Overlaps:</strong> Checks partial interior intersection.</li>
    <li><strong>ST_Disjoint:</strong> Share no space at all.</li>
</ul>

<h3>Distance and measurement</h3>
<ul>
    <li><strong>ST_DWithin:</strong> Tests whether features lie within a given distance while leveraging the spatial index.</li>
    <li><strong>ST_Area, ST_Length, ST_Perimeter:</strong> Return measurements in the units of the SRID.</li>
    <li><strong>Units:</strong> Measure area in a projected CRS, or the result will be in degrees.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use ST_DWithin instead of ST_Distance in a WHERE clause: it can use the spatial index.</p>
</div>
HTML;

echo $topic_19_7;
?>