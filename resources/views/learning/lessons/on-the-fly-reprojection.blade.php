<?php
// CRS Topic 14: On-the-Fly Reprojection
$crs_14 = <<<'HTML'
<p>
    On-the-fly reprojection temporarily transforms mixed-CRS layers on the map canvas so they display together. The underlying files on disk keep their original CRSs even when they appear aligned on screen. Always verify layer CRSs and tool behavior before running measurements or spatial geoprocessing.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain on-the-fly reprojection</li>
    <li>Recognise its limitations during analysis</li>
</ul>

<h3>Visual Guide: Display Rendering vs. Underlying Files</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Mixed Sources</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Roads 4326; Buildings &amp; Wards 32644</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Canvas Display</div>
        <div style="padding: 6px; background: #fff; flex: 1;">On-the-fly visual alignment</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Disk Files</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Original CRSs remain unchanged</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Before Tools</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Verify CRS &amp; tool behavior</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Visual alignment on screen &ne; shared CRS on disk &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Road: EPSG:4326</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Building: EPSG:32644</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Ward: EPSG:32644</div>
</div>

<h3>Important points</h3>
<ul>
    <li>QGIS transforms mixed-CRS layers temporarily for on-screen rendering without modifying the underlying files on disk.</li>
    <li>Before running measurements or geoprocessing tools, check that the CRS is appropriate and that the tool handles transformations properly.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> A map that looks aligned on screen is not proof that the files share a CRS &mdash; always verify before running spatial tools.</p>
</div>
HTML;

echo $crs_14;
?>