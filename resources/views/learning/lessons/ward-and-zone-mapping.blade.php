<?php
// Topic 13.16: Ward and Zone Mapping
$topic_13_16 = <<<'HTML'
<p>Ward and zone mapping divides a city or region into distinct administrative polygons for governance and service delivery. This spatial framework helps authorities allocate resources, conduct elections, and manage local infrastructure.</p>

<h3>Learning goals</h3>
<ul>
    <li>Create administrative boundaries</li>
    <li>Calculate statistics per ward</li>
    <li>Ensure boundaries do not overlap</li>
</ul>



<h3>Administrative levels</h3>
<p>Cities are usually divided into multiple nested levels for efficient management.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Zone</div>
        <div class="gx-body">
            <p>Large regions for planning.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Ward</div>
        <div class="gx-body">
            <p>Smaller areas for local admin.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Block</div>
        <div class="gx-body">
            <p>Groups of adjacent parcels.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Boundaries</div>
        <div class="gx-body">
            <p>Must not overlap.</p>
        </div>
    </div>
</div>
<h3>Assigning a ward</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Draw the ward boundaries as polygons
2. Check for gaps or overlaps
3. Label each ward with its ID
4. Intersect parcels with wards
5. Calculate totals per ward</code></pre>
</div>
<h3>Using boundary data</h3>
<p>Administrative boundaries are the foundation for spatial analysis and reporting.</p>
<ul>
    <li>Use QGIS "Join attributes by location" to sum population or tax data for each ward.</li>
    <li>Ensure the boundary lines share vertices exactly to avoid sliver polygons.</li>
    <li>Keep historical boundary changes documented for accurate temporal analysis.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Validate ward boundaries to ensure they perfectly cover the city area without gaps or overlaps.</p>
</div>
HTML;
echo $topic_13_16;
?>