<?php
// Topic 13.10: Area and Boundary Calculation
$topic_13_10 = <<<'HTML'
<p>Area and boundary calculations derive exact spatial measurements directly from the geometry of a polygon. Using a projected coordinate system ensures these computed areas and lengths match legal records accurately.</p>

<h3>Learning goals</h3>
<ul>
    <li>Calculate area and length</li>
    <li>Convert units</li>
    <li>Compare with records</li>
</ul>



<h3>Units</h3>
<p>State the unit with every value so that figures are not misread.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Square metre</div>
        <div class="gx-body">
            <p>Common base unit.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Hectare</div>
        <div class="gx-body">
            <p>10,000 square metres.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Acre</div>
        <div class="gx-body">
            <p>About 4,046.86 square metres.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Perimeter</div>
        <div class="gx-body">
            <p>Length of the outline.</p>
        </div>
    </div>
</div>
<h3>Checking a parcel area</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Use a suitable projected CRS
2. Calculate the area of the parcel
3. Convert to the required unit
4. Compare with the recorded area
5. Review large differences</code></pre>
</div>
<h3>Checking results</h3>
<p>Calculated and recorded areas often differ slightly, so a tolerance is needed.</p>
<ul>
    <li>Use perimeter for parcel outlines and length for lines.</li>
    <li>Review parcels that differ by more than the tolerance.</li>
</ul>

<h3>Area measurement methods and units</h3>
<ul>
    <li><strong>Coordinate (shoelace) method</strong> – computing polygon area from corner coordinates. Corner points are taken in order, and their cross products give the enclosed area.</li>
    <li><strong>Planimeter</strong> – an instrument once widely used to measure areas on paper maps. A pointer is traced around the boundary and the instrument records the enclosed area.</li>
    <li><strong>Local land units</strong> – acre-based and regional units such as guntha, cent or bigha. Their values can differ between regions, so confirm the conversion before using it.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> State the unit on every report.</p>
</div>
HTML;
echo $topic_13_10;
?>