<?php
// Topic 7.6: Advanced Raster Processing
$topic_7_6 = <<<'HTML'
<p>
    Advanced raster processing prepares rasters for analysis: merging, reprojecting, clipping, reclassifying and converting.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Mosaic and reproject rasters</li>
    <li>Clip a raster to an area</li>
    <li>Reclassify values into classes</li>
    <li>Convert raster to vector</li>
</ul>

<h3>Visual Guide: Five-Step Raster Processing Chain</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Mosaic / VRT</div>
        <div class="gx-body">Merge tiles or build Virtual Raster</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Reproject</div>
        <div class="gx-body">Warp CRS &amp; resample pixel grid</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Clip Mask</div>
        <div class="gx-body">Cut raster to study area boundary</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Reclassify</div>
        <div class="gx-body">Map value ranges to classes (1, 2, 3)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Polygonize</div>
        <div class="gx-body">Convert equal-value cells to polygons</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Join &amp; align &rarr; Trim to study area &rarr; Group into classes &rarr; Export vector or save in Model Builder &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">VRT = Lightweight Pointer</div>
    <div class="gx-chip">Warp = Reproject + Resample</div>
    <div class="gx-chip">Chain in Model Builder (7.18)</div>
</div>

<h3>Tools and what they do</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Task</th>
            <th style="padding:10px; text-align:left;">QGIS tool &amp; action</th>
        </tr>
        <tr><td style="padding:10px;">Mosaic</td><td style="padding:10px;">Raster &rarr; Miscellaneous &rarr; Merge: neighbouring rasters become one</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Virtual raster (VRT)</td><td style="padding:10px;">A small file that points to many rasters so they act as one without copying data</td></tr>
        <tr><td style="padding:10px;">Reproject and resample</td><td style="padding:10px;">Raster &rarr; Projections &rarr; Warp</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Clip</td><td style="padding:10px;">Raster &rarr; Extraction &rarr; Clip Raster by Mask Layer</td></tr>
        <tr><td style="padding:10px;">Reclassify</td><td style="padding:10px;">Reclassify by table: value ranges become classes, e.g. slope into 1, 2, 3</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Raster to vector</td><td style="padding:10px;">Raster &rarr; Conversion &rarr; Polygonize: cells of equal value become polygons</td></tr>
    </table>
</div>

<h3>Repeating the chain</h3>
<ul>
    <li>Chain these steps in Model Builder (7.18) to repeat them automatically on new datasets.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Do the heavy steps once and save the result, instead of repeating them each session.</p>
</div>
HTML;

echo $topic_7_6;
?>