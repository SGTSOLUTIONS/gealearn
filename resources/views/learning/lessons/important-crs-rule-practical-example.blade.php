<?php
// CRS Topic 16: Important CRS Rule & Practical Example
$crs_16 = <<<'HTML'
<p>
    Before running overlay tools like Clip, Intersect, or Union, ensure all input layers have a common CRS. Reproject mismatched layers (such as EPSG:4326 roads to EPSG:32644) into a shared projected CRS first. Consistent CRSs guarantee accurate spatial alignment, lengths, intersections, and ward-level summaries.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Apply the pre-overlay CRS rule</li>
    <li>Execute the six-step municipal GIS fix</li>
</ul>

<h3>Visual Guide: Six-Step Municipal GIS Workflow</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1&ndash;2 Inspect</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Open Roads &amp; check EPSG:4326</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">3 Export 32644</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Save Features As EPSG:32644</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">4&ndash;5 Align</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Add reprojected layer &amp; verify fit</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">6 Analyse</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Clip, Intersect, or road length/ward</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Common CRS across all inputs before Clip / Intersect / Union &rarr;
</div>

<h3>Municipal GIS layer status</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">GIS Layer</th>
            <th style="padding:10px; text-align:left;">Current CRS</th>
            <th style="padding:10px; text-align:left;">Status</th>
        </tr>
        <tr><td style="padding:10px;">Ward Boundary</td><td style="padding:10px;">EPSG:32644</td><td style="padding:10px;">Target projected CRS (metres)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Road Network</td><td style="padding:10px;">EPSG:4326</td><td style="padding:10px;">Different CRS (geographic degrees)</td></tr>
        <tr><td style="padding:10px;">Building Polygons</td><td style="padding:10px;">EPSG:32644</td><td style="padding:10px;">Target projected CRS (metres)</td></tr>
    </table>
</div>

<h3>Six-step municipal fix</h3>
<ul>
    <li>1. Open the Road Network layer in QGIS.</li>
    <li>2. Check its current CRS (EPSG:4326) in Layer Properties.</li>
    <li>3. Export or save it using the target CRS EPSG:32644 (Right-click &rarr; Export &rarr; Save Features As...).</li>
    <li>4. Add the newly reprojected Road Network layer to the GIS project.</li>
    <li>5. Check that all three layers (Ward Boundary, Road Network, Building Polygons) align correctly.</li>
    <li>6. Perform the required spatial analysis (such as Clip, Intersect, or road length per ward).</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always reproject mismatched layers to a shared projected CRS before computing road lengths or parcel areas.</p>
</div>
HTML;

echo $crs_16;
?>