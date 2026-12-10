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

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Zone</div>
        <div style="padding:15px; text-align:center;">
            <p>Large regions for planning.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Ward</div>
        <div style="padding:15px; text-align:center;">
            <p>Smaller areas for local admin.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Block</div>
        <div style="padding:15px; text-align:center;">
            <p>Groups of adjacent parcels.</p>
        </div>
    </div>
    <div style="border:1px solid #7c3aed; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#7c3aed; color:white; padding:12px; font-weight:bold; text-align:center;">Boundaries</div>
        <div style="padding:15px; text-align:center;">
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