<?php
// Topic 7.12: 3D GIS
$topic_7_12 = <<<'HTML'
<p>
    3D GIS represents spatial features with elevation or height alongside horizontal coordinates for volumetric and vertical analysis.
    Using consistent horizontal and vertical units ensures accurate heights, slopes, line-of-sight checks, and 3D relationships.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain what 3D GIS stores</li>
    <li>Tell 2.5D from true 3D</li>
    <li>Open a 3D view in QGIS</li>
    <li>Name data for a 3D scene</li>
</ul>
<h3>Visual Guide: 2.5D Surface vs. True 3D</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 2D Map (X, Y)</div>
        <div class="gx-body">Flat horizontal position only</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 2.5D Surface</div>
        <div class="gx-body">One Z height per X, Y (DEM terrain)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 True 3D</div>
        <div class="gx-body">Volumes &amp; multiple Zs (floors, tunnels)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 3D Analysis</div>
        <div class="gx-body">Line of sight, viewshed, shadows, volume</div>
    </div>
</div>

<h3>2.5D and True 3D</h3>
<p>
    2.5D surfaces store a single Z height per X, Y coordinate, such as a terrain elevation model.
    True 3D models volumes and multiple heights at one X, Y location, such as building floors or tunnels.
</p>

<h3>3D in QGIS</h3>
<p>
    Open a 3D map view from the View menu and load DEMs, LiDAR point clouds, extruded footprints, or 3D models.
    Use 3D views to evaluate line of sight, viewsheds, shadows, and volumes when vertical geometry matters.
</p>



<h3>3D in QGIS at a glance</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Item</th>
            <th style="padding:10px; text-align:left;">Detail</th>
        </tr>
        <tr><td style="padding:10px;">Where</td><td style="padding:10px;">View &rarr; New 3D Map View</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Data</td><td style="padding:10px;">DEMs, LiDAR point clouds, extruded footprints, and 3D models</td></tr>
        <tr><td style="padding:10px;">Analysis</td><td style="padding:10px;">Line of sight, viewshed, shadows, and volumes</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Start with the 2.5D terrain view; add true 3D only when the question needs it.</p>
</div>
HTML;

echo $topic_7_12;
?>