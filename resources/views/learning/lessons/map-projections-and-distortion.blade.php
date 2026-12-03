<?php
// CRS Topic 8: Map Projections and Distortion
$crs_8 = <<<'HTML'
<p>
    A map projection mathematically converts curved Earth coordinates onto a flat two-dimensional surface. Flattening the Earth always introduces distortion across shape, distance, area, and direction. Choose projections (conformal, equal-area, equidistant, or compromise) based on your analysis goal.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Identify projection families</li>
    <li>Explain the four types of distortion</li>
</ul>

<h3>Visual Guide: Projection Families &amp; Preserved Properties</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Cylindrical</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Mercator, Transverse Mercator</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">+</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Conic</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Lambert Conformal, Albers</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">+</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Azimuthal</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Planar projections from a point</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Four Distortions</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Shape, distance, area, direction</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Three geometric families &rarr; Choose property matching analytical task &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Conformal = Local Angles/Shapes</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Equal-Area = True Land Size</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Equidistant &amp; Compromise</div>
</div>

<h3>Projection properties</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Projection Property</th>
            <th style="padding:10px; text-align:left;">What It Preserves</th>
            <th style="padding:10px; text-align:left;">Common Examples</th>
        </tr>
        <tr><td style="padding:10px;">Conformal</td><td style="padding:10px;">Local angles and feature shapes</td><td style="padding:10px;">Mercator, Transverse Mercator (UTM), Lambert Conformal Conic</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Equal-Area</td><td style="padding:10px;">True relative size and land area</td><td style="padding:10px;">Albers Equal-Area Conic, Lambert Azimuthal Equal-Area, Mollweide</td></tr>
        <tr><td style="padding:10px;">Equidistant</td><td style="padding:10px;">True distances from a central point or line</td><td style="padding:10px;">Azimuthal Equidistant, Plate Carr&eacute;e (along meridians)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Compromise</td><td style="padding:10px;">Balanced, low overall visual distortion</td><td style="padding:10px;">Robinson, Winkel Tripel</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> No flat map preserves shape, area, distance, and direction simultaneously &mdash; always select the projection property that matches your analytical task.</p>
</div>
HTML;

echo $crs_8;
?>