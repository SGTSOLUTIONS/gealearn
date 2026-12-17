<?php
// Topic 7.10: Suitability Analysis
$topic_7_10 = <<<'HTML'
<p>
    Suitability analysis ranks locations for a purpose by combining several factor layers and excluding unsuitable land.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Describe the suitability workflow</li>
    <li>Reclassify factors to common scores</li>
    <li>Combine factors and exclusions</li>
    <li>Check the result</li>
</ul>

<h3>Visual Guide: Five-Step Suitability Workflow</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Criteria</div>
        <div class="gx-body">Define slope, road distance &amp; land use</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Reclassify</div>
        <div class="gx-body">Score each layer on common scale (1&ndash;3)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Add / Weight</div>
        <div class="gx-body">Combine factor scores in Raster Calc</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Mask Exclusions</div>
        <div class="gx-body">Multiply by mask (remove water/protected)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Rank Sites</div>
        <div class="gx-body">High (8&ndash;9), Medium (6&ndash;7), Low (3&ndash;5)</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Common score scale &rarr; Weighted sum &times; constraint mask &rarr; Sensitivity &amp; visual check &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">Factors = Rank Remaining Land</div>
    <div class="gx-chip">Constraints = Exclude Land</div>
    <div class="gx-chip">Test Weight Sensitivity</div>
</div>

<h3>Scores and classes</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Item</th>
            <th style="padding:10px; text-align:left;">Detail</th>
        </tr>
        <tr><td style="padding:10px;">Factor scores</td><td style="padding:10px;">Slope, road distance and land use, each scored 1&ndash;3</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Why reclassify</td><td style="padding:10px;">Puts different units (slope %, distance m) on a common scale</td></tr>
        <tr><td style="padding:10px;">Result classes</td><td style="padding:10px;">High (8&ndash;9), medium (6&ndash;7), low (3&ndash;5)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Excluded</td><td style="padding:10px;">Water and protected land</td></tr>
    </table>
</div>

<h3>Constraints, factors and checks</h3>
<ul>
    <li>Constraints exclude areas; factors rank the remaining areas by score.</li>
    <li>Combine with a weighted sum in the Raster Calculator, multiplied by the constraint mask.</li>
    <li>Review the top sites visually and test how sensitive they are to the weights.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Write down the criteria and scores first; they are your assumptions and others must be able to challenge them.</p>
</div>
HTML;

echo $topic_7_10;
?>