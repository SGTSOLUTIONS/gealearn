<?php
// Topic 13.4: Parcel Management
$topic_13_4 = <<<'HTML'
<p>Parcel management tracks the historical and spatial changes of land parcels over time. It ensures that when land is split, merged, or transferred, the map and its ownership history remain perfectly accurate.</p>

<h3>Learning goals</h3>
<ul>
    <li>Describe split and merge</li>
    <li>Keep parcel history</li>
    <li>Check areas after changes</li>
</ul>

<h3>Splitting a parcel</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Confirm the approved split
2. Close the old parcel with an end date
3. Draw the new parcels
4. Link each new parcel to the old one
5. Check that the areas add up</code></pre>
</div>

<h3>Types of change</h3>
<p>Each kind of change affects the shape or the owner in a different way.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Subdivision</div>
        <div style="padding:15px; text-align:center;">
            <p>One parcel becomes several.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Merger</div>
        <div style="padding:15px; text-align:center;">
            <p>Adjacent parcels become one.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Transfer</div>
        <div style="padding:15px; text-align:center;">
            <p>Owner changes, shape stays.</p>
        </div>
    </div>
    <div style="border:1px solid #7c3aed; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#7c3aed; color:white; padding:12px; font-weight:bold; text-align:center;">History</div>
        <div style="padding:15px; text-align:center;">
            <p>Old records are kept.</p>
        </div>
    </div>
</div>

<h3>Good practice</h3>
<p>A clear history lets anyone trace how a present parcel was formed.</p>
<ul>
    <li>A parent-child link records which parcel each new one came from.</li>
    <li>New areas should add up to the old area, within tolerance.</li>
</ul>

<h3>Reorganising and acquiring land</h3>
<ul>
    <li><strong>Land consolidation</strong> – rearranging scattered holdings into larger, compact plots. It can improve access, irrigation and the efficient use of farm machinery.</li>
    <li><strong>Land acquisition</strong> – obtaining private land for public projects under the law. Parcel maps help to identify affected owners and calculate the area to be taken.</li>
    <li><strong>Layout approval</strong> – official checking of a proposed plot layout before development. The check covers road widths, plot sizes, open spaces and basic services.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Never delete an old parcel; give it an end date.</p>
</div>
HTML;
echo $topic_13_4;
?>