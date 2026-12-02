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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Mosaic / VRT</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Merge tiles or build Virtual Raster</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Reproject</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Warp CRS &amp; resample pixel grid</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Clip Mask</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Cut raster to study area boundary</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Reclassify</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Map value ranges to classes (1, 2, 3)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 Polygonize</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Convert equal-value cells to polygons</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Join &amp; align &rarr; Trim to study area &rarr; Group into classes &rarr; Export vector or save in Model Builder &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">VRT = Lightweight Pointer</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Warp = Reproject + Resample</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Chain in Model Builder (7.18)</div>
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