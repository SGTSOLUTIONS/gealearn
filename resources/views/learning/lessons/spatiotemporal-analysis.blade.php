<?php
// Topic 7.16: Spatiotemporal Analysis
$topic_7_16 = <<<'HTML'
<p>
    Spatiotemporal analysis examines how space and time interact simultaneously across trajectories, hot spots, and landscape change.
    Controlling for sampling effort, seasonal cycles, and boundary shifts keeps space-time conclusions accurate.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Describe trajectories</li>
    <li>Explain a space-time cube</li>
    <li>Recognise emerging hot spots</li>
    <li>Name suitable tools</li>
</ul>

<h3>Visual Guide: Space-Time Approaches</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Trajectories</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Timestamped paths &amp; movement</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">+</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Space-Time Cube</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Time steps stacked per spatial cell</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">+</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Hot Spots</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Clusters appearing or fading over time</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Time Step</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Pick hour, day, or month bin first</div>
    </div>
</div>

<div style="margin: 15px 0; padding: 10px 14px; background: #f4f7fa; border-left: 4px solid #04AA6D; border-radius: 4px; font-family: monospace; font-size: 13px;">
    Choose Time Step &rarr; Trajectories / Space-Time Cube &rarr; Detect Trends &amp; Emerging Hot Spots &rarr; Validate Patterns
</div>

<h3>Three Spatiotemporal Approaches</h3>
<p>
    Trajectories track timestamped movement paths of animals, vehicles, or people, while space-time cubes stack time steps per cell.
    Emerging hot spot analysis identifies clusters that intensify, appear, or fade across both place and time.
</p>

<h3>Patterns, Examples &amp; Tools</h3>
<p>
    Apply spatiotemporal methods to disease spread, traffic peaks, migration, and monthly crime hot spots.
    Explore data with QGIS Temporal Controller and trajectory plugins, or analyze with Python tools like MovingPandas.
</p>



<h3>Patterns, examples and tools</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Item</th>
            <th style="padding:10px; text-align:left;">Detail</th>
        </tr>
        <tr><td style="padding:10px;">Patterns sought</td><td style="padding:10px;">Trends, emerging hot spots, and clusters that exist in both place and time</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Examples</td><td style="padding:10px;">Disease spread, traffic peaks, migration, monthly crime hot spots</td></tr>
        <tr><td style="padding:10px;">Tools</td><td style="padding:10px;">QGIS Temporal Controller and trajectory plugins, Python (MovingPandas), space-time mining tools</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Decide the time step (hour, day, month) before building a space-time cube.</p>
</div>
HTML;

echo $topic_7_16;
?>