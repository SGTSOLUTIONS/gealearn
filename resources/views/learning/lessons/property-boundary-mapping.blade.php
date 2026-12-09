<?php
// Topic 13.3: Property Boundary Mapping
$topic_13_3 = <<<'HTML'
<p>Boundary mapping records the legal outline of each property by combining survey data, deeds, and physical field marks. It ensures that neighboring parcels fit together exactly without gaps or overlaps.</p>

<h3>Learning goals</h3>
<ul>
    <li>Identify boundary sources</li>
    <li>Join corner points</li>
    <li>Avoid gaps and overlaps</li>
</ul>

<h3>From corners to a boundary</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Collect deeds and old maps
2. Locate the corner marks on site
3. Survey each corner point
4. Join the corners into a closed shape
5. Check against neighbouring parcels</code></pre>
</div>

<h3>Sources of a boundary</h3>
<p>Good boundary mapping compares several kinds of evidence before a line is accepted.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Survey</div>
        <div style="padding:15px; text-align:center;">
            <p>Measured corner positions.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Deeds</div>
        <div style="padding:15px; text-align:center;">
            <p>Written description of the land.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Village maps</div>
        <div style="padding:15px; text-align:center;">
            <p>Earlier mapped boundaries.</p>
        </div>
    </div>
    <div style="border:1px solid #7c3aed; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#7c3aed; color:white; padding:12px; font-weight:bold; text-align:center;">Field marks</div>
        <div style="padding:15px; text-align:center;">
            <p>Stones and pins on site.</p>
        </div>
    </div>
</div>

<h3>Rules to follow</h3>
<p>Neighbouring parcels must be drawn so that they fit together exactly.</p>
<ul>
    <li>Shared boundaries use the same vertices.</li>
    <li>Fix tiny gaps with snapping or topology rules in QGIS.</li>
    <li>Disputes are noted as attributes and settled by the legal process.</li>
</ul>

<h3>Boundary types and land rights</h3>
<ul>
    <li><strong>General and fixed boundaries</strong> – approximate features versus precisely surveyed lines. The legal effect of each type depends on the land laws that apply in the region.</li>
    <li><strong>Natural boundaries</strong> – rivers, ridges or coastlines that can shift over time. Erosion or deposits can move them, and legal rules decide how the ownership is affected.</li>
    <li><strong>Easements</strong> – a right to use part of another property, for example for access. It is recorded with the parcel because it usually continues when the owner changes.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Turn on snapping before you digitise neighbouring parcels.</p>
</div>
HTML;
echo $topic_13_3;
?>