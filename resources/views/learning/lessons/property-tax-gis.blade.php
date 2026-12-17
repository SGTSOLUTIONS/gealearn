<?php
// Topic 13.14: Property Tax GIS
$topic_13_14 = <<<'HTML'
<p>Property Tax GIS combines spatial parcel maps with tax assessment data to calculate and collect revenue efficiently. It allows tax authorities to locate properties, verify assessments, and identify unassessed buildings.</p>

<h3>Learning goals</h3>
<ul>
    <li>Join tax data to parcels</li>
    <li>Calculate tax visually</li>
    <li>Find missing properties</li>
</ul>



<h3>What tax GIS links</h3>
<p>The map is the key to finding and verifying all the information needed for taxation.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Parcel</div>
        <div class="gx-body">
            <p>The physical land boundary.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Owner</div>
        <div class="gx-body">
            <p>Who pays the tax.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Valuation</div>
        <div class="gx-body">
            <p>Assessed worth of the land.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Status</div>
        <div class="gx-body">
            <p>Paid, unpaid, or exempt.</p>
        </div>
    </div>
</div>
<h3>Checking a tax record</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Select the property on the map
2. View the linked tax assessment
3. Check the building footprint area
4. Compare with the declared area
5. Flag discrepancies for inspection</code></pre>
</div>
<h3>Finding untaxed properties</h3>
<p>GIS makes it easy to spot properties that should be paying tax but are not.</p>
<ul>
    <li>Compare new building footprints against the active tax roll to find unassessed structures.</li>
    <li>Overlay zoning maps with actual land use to detect illegal commercial use on residential parcels.</li>
    <li>Use heat maps to identify neighbourhoods with low collection rates.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Keep tax assessment data secure and restrict access to private owner information.</p>
</div>
HTML;
echo $topic_13_14;
?>