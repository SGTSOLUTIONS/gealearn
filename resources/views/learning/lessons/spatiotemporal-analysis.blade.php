<?php
// Topic: Spatiotemporal Analysis
$topic_spatiotemporal = <<<'HTML'
<p>
    Spatiotemporal analysis examines how space and time interact simultaneously—such as movement trajectories, shifting hot spots, and space-time change. Analyzing location and time together reveals patterns that static maps or non-spatial time charts miss. Controlling for sampling shifts, boundary edits, and seasonal cycles keeps conclusions reliable.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Analyze how spatial patterns evolve over time across places</li>
    <li>Work with trajectories, change detection, and space-time comparisons</li>
    <li>Identify confounding factors like changing boundaries or observation effort</li>
</ul>

<h3>Visual Guide: Space + Time Interaction</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Where &amp; When</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Pair geometry/location with timestamp</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Pattern Type</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Tracks, diffusion, hot spots or change</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Confounders</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Boundary changes, effort &amp; season</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Validate</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Compare baselines &amp; rate metrics</div>
    </div>
</div>

<h3>Common spatiotemporal patterns</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Pattern</th>
            <th style="padding:10px; text-align:left;">What You Observe</th>
            <th style="padding:10px; text-align:left;">Example Application</th>
        </tr>
        <tr><td style="padding:10px;">Trajectories / Movement</td><td style="padding:10px;">Ordered paths, speed, stops, and origins/destinations</td><td style="padding:10px;">Fleet routing, wildlife migration, commuter flows</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Spread &amp; Diffusion</td><td style="padding:10px;">Extent expanding, contracting, or jumping across locations</td><td style="padding:10px;">Urban growth, wildfire fronts, disease clusters</td></tr>
        <tr><td style="padding:10px;">Space-Time Change</td><td style="padding:10px;">Persistent vs. emerging or shifting clusters across periods</td><td style="padding:10px;">Seasonal water extent, land-cover transitions</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Normalize counts by exposure, population, or observation effort so a spike in reporting is not mistaken for a physical surge.</p>
</div>
HTML;

echo $topic_spatiotemporal;
?>