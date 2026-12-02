<?php
// Topic 7.9: Flood Risk Mapping
$topic_7_9 = <<<'HTML'
<p>
    Flood risk maps combine how likely a flood is with what it would affect and how badly.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Define hazard, exposure and vulnerability</li>
    <li>Score and combine the factors</li>
    <li>Classify risk into low, medium and high</li>
    <li>Know the limits of a simple DEM method</li>
</ul>

<h3>Visual Guide: Hazard &times; Exposure &times; Vulnerability</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Hazard (1&ndash;3)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Flood extent/depth from river, rain or DEM</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&times;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Exposure (1&ndash;3)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Buildings, roads, people &amp; land in zone</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&times;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Vulnerability (1&ndash;3)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Susceptibility to harm (building, age, income)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Risk Score</div>
        <div style="padding: 6px; background: #fff; flex: 1;">3&times;2&times;3=18 | 2&times;3&times;1=6 | 1&times;1&times;2=2</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 Risk Classes</div>
        <div style="padding: 6px; background: #fff; flex: 1;">High (12+), Medium (5&ndash;11), Low (&lt;5)</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Risk = Hazard &times; Exposure &times; Vulnerability &rarr; Overlay / intersect exposure &rarr; Classify severity &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">High Risk = 12 and above</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Medium Risk = 5 to 11</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Low Risk = Below 5</div>
</div>

<h3>The three factors</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Factor</th>
            <th style="padding:10px; text-align:left;">What it represents</th>
        </tr>
        <tr><td style="padding:10px;">Hazard</td><td style="padding:10px;">Flood extent or depth from river, rainfall or DEM modelling</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Exposure</td><td style="padding:10px;">Buildings, roads, people and land use inside the hazard zone</td></tr>
        <tr><td style="padding:10px;">Vulnerability</td><td style="padding:10px;">How easily people or assets suffer damage: building type, income, age</td></tr>
    </table>
</div>

<h3>Combining and simple methods</h3>
<ul>
    <li>Score each factor 1 (low) to 3 (high), multiply or weight, then classify into low, medium and high.</li>
    <li>Exposure is found with overlay or intersect tools.</li>
    <li>A simple DEM method flags cells below a chosen water level with the Raster Calculator; it is only an approximation.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Hazard alone is not risk: an empty floodplain is hazardous but low risk.</p>
</div>
HTML;

echo $topic_7_9;
?>