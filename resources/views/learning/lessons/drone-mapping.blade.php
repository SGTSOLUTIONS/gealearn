<?php
// Topic 6.4: Drone Mapping
$topic_6_4 = <<<'HTML'
<p>
    Drone mapping uses small unmanned aircraft (UAVs) with cameras or sensors to map small areas at very high detail.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Describe the drone mapping workflow</li>
    <li>Know typical overlap values</li>
    <li>Explain ground control points</li>
    <li>Check local flying rules</li>
</ul>

<h3>Visual Guide: End-to-End Drone Mapping Workflow</h3>
<div style="display: flex; justify-content: space-between; align-items: stretch; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="width: 18%; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Plan Flight</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Set area polygon, altitude (&le;120 m) &amp; overlap</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Place GCPs</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Survey 5+ ground targets across the site</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Auto Fly</div>
        <div style="padding: 6px; background: #fff; flex: 1;">UAV flies automated grid capturing nadir photos</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Process</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Photogrammetry aligns images &amp; ties GCPs</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 Products</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Export orthomosaic, DSM, DTM &amp; 3D point cloud</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Mission setup &rarr; Ground control &rarr; Image capture &rarr; SfM reconstruction &rarr; GIS deliverables &rarr;
</div>

<div style="display: flex; justify-content: space-around; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Orthomosaic (cm-level)</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">DSM / DTM Elevation</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">3D Point Cloud</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Check Local Aviation Rules</div>
</div>

<h3>Survey set-up</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Item</th>
            <th style="padding:10px; text-align:left;">Typical value</th>
        </tr>
        <tr><td style="padding:10px;">Forward overlap</td><td style="padding:10px;">75&ndash;80%</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Side overlap</td><td style="padding:10px;">65&ndash;70%</td></tr>
        <tr><td style="padding:10px;">GCPs</td><td style="padding:10px;">5 or more, spread across the area</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Height limit</td><td style="padding:10px;">Often 120 m; check local rules</td></tr>
    </table>
</div>

<h3>Products and quality</h3>
<ul>
    <li>Products &ndash; orthomosaic, DSM, DTM, 3D point cloud and 3D models.</li>
    <li>GCPs &ndash; ground control points are marked points with surveyed coordinates that improve absolute accuracy.</li>
    <li>Quality depends on flight height, overlap, light, wind and camera sharpness.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Fly in even light and spread five or more GCPs across the area for the best accuracy.</p>
</div>
HTML;

echo $topic_6_4;
?>