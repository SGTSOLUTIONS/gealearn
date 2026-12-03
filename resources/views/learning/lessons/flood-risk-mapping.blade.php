<?php
// Topic 7.14: Flood Hazard & Risk Mapping
$topic_7_14 = <<<'HTML'
<p>
    Flood hazard mapping identifies where inundation may occur using elevation, slope, proximity to drainage, and runoff.
    Flood risk combines hazard severity with exposure of people and assets and vulnerability of what is impacted.
    Overlaying flood zones with buildings, roads, and critical facilities supports preparedness and mitigation.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Distinguish flood hazard from flood risk</li>
    <li>Combine terrain, drainage, and land-use factors</li>
    <li>Assess exposure of buildings, roads, and assets</li>
    <li>Interpret limitations of static GIS flood models</li>
</ul>

<h3>Visual Guide: Hazard, Exposure &amp; Vulnerability to Risk</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Terrain &amp; Flow</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Low elevation, flat slope, river dist</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Flood Hazard</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Likelihood &amp; severity of flooding</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">+</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Exposure</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Buildings, roads &amp; population in zone</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">+</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Vulnerability</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Susceptibility &amp; coping capacity</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 Flood Risk</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Prioritized assets &amp; evacuation routes</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Static elevation/index maps omit unsteady flow &amp; drainage capacity &rarr;
</div>

<h3>Flood mapping components</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Concept</th>
            <th style="padding:10px; text-align:left;">What It Measures</th>
            <th style="padding:10px; text-align:left;">GIS Output Example</th>
        </tr>
        <tr><td style="padding:10px;">Flood Hazard</td><td style="padding:10px;">Physical potential for inundation (depth, extent, susceptibility)</td><td style="padding:10px;">Low/moderate/high flood susceptibility raster</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Exposure</td><td style="padding:10px;">Assets, land use, or people located inside hazard zones</td><td style="padding:10px;">Count of buildings or km of roads intersecting flood zone</td></tr>
        <tr><td style="padding:10px;">Vulnerability</td><td style="padding:10px;">Degree of harm or fragility when exposed to flooding</td><td style="padding:10px;">Priority index combining critical services and fragile structures</td></tr>
    </table>
</div>

<h3>Key takeaways</h3>
<ul>
    <li>High hazard in an uninhabited marsh differs from moderate hazard over dense housing and arterial roads.</li>
    <li>Static terrain/index overlays do not capture hydraulic momentum, levee breaches, or storm-drain backwater.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Validate flood extents against historical flood marks or observed waterlines whenever available.</p>
</div>
HTML;

echo $topic_7_14;
?>