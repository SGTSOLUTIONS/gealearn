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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Criteria</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Define slope, road distance &amp; land use</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Reclassify</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Score each layer on common scale (1&ndash;3)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Add / Weight</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Combine factor scores in Raster Calc</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Mask Exclusions</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Multiply by mask (remove water/protected)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 Rank Sites</div>
        <div style="padding: 6px; background: #fff; flex: 1;">High (8&ndash;9), Medium (6&ndash;7), Low (3&ndash;5)</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Common score scale &rarr; Weighted sum &times; constraint mask &rarr; Sensitivity &amp; visual check &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Factors = Rank Remaining Land</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Constraints = Exclude Land</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Test Weight Sensitivity</div>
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