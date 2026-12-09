<?php
// Topic 13.18: Spatial Data Validation
$topic_13_18 = <<<'HTML'
<p>Spatial data validation checks GIS datasets for geometric errors, topological flaws, and attribute inconsistencies. Clean data is essential for accurate analysis, mapping, and decision-making in property management.</p>

<h3>Learning goals</h3>
<ul>
    <li>Run topology checks</li>
    <li>Fix geometry errors</li>
    <li>Validate attribute fields</li>
</ul>

<h3>Validating a dataset</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Check the coordinate system
2. Run geometry validity checks
3. Apply topology rules
4. Review attribute domains
5. Fix errors and re-check</code></pre>
</div>

<h3>What to validate</h3>
<p>Validation looks at both the physical shapes and the data stored with them.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Geometry</div>
        <div style="padding:15px; text-align:center;">
            <p>Self-intersecting polygons.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Topology</div>
        <div style="padding:15px; text-align:center;">
            <p>Gaps and overlaps.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Attributes</div>
        <div style="padding:15px; text-align:center;">
            <p>Missing or invalid values.</p>
        </div>
    </div>
    <div style="border:1px solid #7c3aed; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#7c3aed; color:white; padding:12px; font-weight:bold; text-align:center;">CRS</div>
        <div style="padding:15px; text-align:center;">
            <p>Correct map projection.</p>
        </div>
    </div>
</div>

<h3>Tools and rules</h3>
<p>GIS software provides tools to automate finding and fixing these errors.</p>
<ul>
    <li>Use the "Check Validity" tool in QGIS to find self-intersections and unclosed rings.</li>
    <li>Set up topology rules (e.g., "must not overlap" or "must not have gaps") for parcel layers.</li>
    <li>Use attribute forms with drop-down lists or value maps to prevent data entry errors.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Make data validation a standard step before publishing any layer or running spatial analysis.</p>
</div>
HTML;
echo $topic_13_18;
?>