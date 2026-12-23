<?php
// Topic 16.15: Develop a GIS-Based Property Tax System
$topic_16_15 = <<<'HTML'
<p>The system measures every property, applies the tax rate and shows what is due and what has been paid.</p>

<h3>Learning goals</h3>
<ul>
    <li>Link parcels, buildings and zones</li>
    <li>Calculate tax due</li>
    <li>Report arrears</li>
</ul>

<h3>Visual Guide: From parcel to tax bill</h3>
<img src="/images/tax.png" alt="gowsi" style="width:100%; height:auto; display:block;">


<h3>From parcel to tax bill</h3>
<ol>
    <li>Prepare parcels, building footprints, zones and a rate table.</li>
    <li>Join buildings to parcels and parcels to zones with spatial joins.</li>
    <li>Calculate the taxable area and the tax due (area x zone rate, following the local rules).</li>
    <li>Link payments by property ID to get paid and arrears.</li>
    <li>Map the arrears by ward and list the buildings that have no tax record.</li>
    <li>Produce a bill for each property and a summary for each ward.</li>
</ol>

<h3>Parts of the tax system</h3>
<p>Data from several sources flows into one bill.</p>
<ul>
    <li><strong>Parcels and buildings:</strong> What exists on the ground.</li>
    <li><strong>Zones and rates:</strong> Decide the rate for each property.</li>
    <li><strong>Payments:</strong> Linked to each property by ID.</li>
    <li><strong>Bills and reports:</strong> One per property and one per ward.</li>
</ul>

<h3>Checking the calculation</h3>
<p>Money is involved, so every number should be checked.</p>
<ul>
    <li>For example, 450 square metres at a zone rate of 10 gives a tax due of 4,500.</li>
    <li>Follow local tax rules, because the map supports the rules but does not replace them.</li>
</ul>

<h3>Rates, payments and missed properties</h3>
<ul>
    <li><strong>Zone rates:</strong> Each zone has its own rate under the local rules. Keep the rate table separate from the map.</li>
    <li><strong>Arrears:</strong> Arrears are the tax due minus the amount paid. Map them by ward to plan collection.</li>
    <li><strong>Missed properties:</strong> Buildings on the map with no tax record may be missing from the roll. Verify them in the field before billing.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Check the calculation by hand on a few properties before running the whole city.</p>
</div>
HTML;
echo $topic_16_15;
?>