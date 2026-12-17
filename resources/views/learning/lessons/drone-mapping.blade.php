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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Plan Flight</div>
        <div class="gx-body">Set area polygon, altitude (&le;120 m) &amp; overlap</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Place GCPs</div>
        <div class="gx-body">Survey 5+ ground targets across the site</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Auto Fly</div>
        <div class="gx-body">UAV flies automated grid capturing nadir photos</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Process</div>
        <div class="gx-body">Photogrammetry aligns images &amp; ties GCPs</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Products</div>
        <div class="gx-body">Export orthomosaic, DSM, DTM &amp; 3D point cloud</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Mission setup &rarr; Ground control &rarr; Image capture &rarr; SfM reconstruction &rarr; GIS deliverables &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">Orthomosaic (cm-level)</div>
    <div class="gx-chip">DSM / DTM Elevation</div>
    <div class="gx-chip">3D Point Cloud</div>
    <div class="gx-chip">Check Local Aviation Rules</div>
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