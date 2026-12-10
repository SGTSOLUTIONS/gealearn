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

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Parcel</div>
        <div style="padding:15px; text-align:center;">
            <p>The physical land boundary.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Owner</div>
        <div style="padding:15px; text-align:center;">
            <p>Who pays the tax.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Valuation</div>
        <div style="padding:15px; text-align:center;">
            <p>Assessed worth of the land.</p>
        </div>
    </div>
    <div style="border:1px solid #7c3aed; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#7c3aed; color:white; padding:12px; font-weight:bold; text-align:center;">Status</div>
        <div style="padding:15px; text-align:center;">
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