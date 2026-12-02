<?php
// Topic 7.8: Watershed Delineation
$topic_7_8 = <<<'HTML'
<p>
    A watershed is the area that drains to a chosen outlet. It is derived from flow direction and flow accumulation.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Describe the five delineation steps</li>
    <li>Define watershed and pour point</li>
    <li>Explain why the pour point is snapped</li>
    <li>Name uses of watersheds</li>
</ul>

<h3>Visual Guide: Five-Step Watershed Delineation</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Fill Sinks</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Remove pits in the input DEM</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Flow Dir.</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Steepest downhill neighbour per cell</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Accumulation</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Upstream cell count identifies streams</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Pour Point</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Choose outlet &amp; snap to high flow cell</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 Delineate</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Extract basin bounded by ridge lines</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Flow path &amp; accumulation &rarr; Snap outlet to stream cell &rarr; Ridge lines form basin boundary &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Unsnapped = Tiny Basin Risk</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Ridge Lines = Divide</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Floods, Water Supply &amp; Erosion</div>
</div>

<h3>Watershed terms</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Term</th>
            <th style="padding:10px; text-align:left;">Meaning</th>
        </tr>
        <tr><td style="padding:10px;">Watershed</td><td style="padding:10px;">Land area where all water drains to one outlet (also catchment or basin)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Pour point</td><td style="padding:10px;">The outlet you choose; the watershed is everything that drains to it</td></tr>
        <tr><td style="padding:10px;">Boundary</td><td style="padding:10px;">Ridge lines: the highest ground around the basin</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Snapping</td><td style="padding:10px;">The pour point must sit on a high-accumulation stream cell, otherwise the basin comes out tiny</td></tr>
    </table>
</div>

<h3>Uses</h3>
<ul>
    <li>Flood studies, water supply, erosion control and planning.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Check the result by overlaying known rivers: the stream should lie inside the basin.</p>
</div>
HTML;

echo $topic_7_8;
?>   