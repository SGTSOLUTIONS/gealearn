<?php
// CRS Topic 17: Common CRS Problems in GIS
$crs_17 = <<<'HTML'
<p>
    CRS issues cause misaligned layers, wrong locations, missing .prj definitions, or inaccurate distance and area values. Common causes include wrong CRS tags, swapped X/Y coordinates, angular degree units, or datum mismatches. Diagnose the symptom first &mdash; assigning missing CRSs before reprojecting and using metric CRSs for measurements.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Diagnose CRS errors from symptoms</li>
    <li>Apply the correct fix</li>
</ul>

<h3>Visual Guide: Symptom &rarr; Cause &rarr; Fix</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Misaligned</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Bad CRS tag &rarr; fix assigned CRS</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Wrong Spot</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Swapped X/Y &rarr; X=Lon, Y=Lat</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Bad Dist/Area</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Degrees/distortion &rarr; UTM/Equal-Area</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Unknown CRS</div>
        <div style="padding: 6px; background: #fff; flex: 1;">No .prj &rarr; Assign first, then reproject</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Match symptom to root cause before editing coordinates &rarr;
</div>

<h3>Troubleshooting table</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Problem</th>
            <th style="padding:10px; text-align:left;">Possible Reason</th>
            <th style="padding:10px; text-align:left;">Solution</th>
        </tr>
        <tr><td style="padding:10px;">Layers do not align</td><td style="padding:10px;">Incorrect CRS definition</td><td style="padding:10px;">Check and correct the assigned CRS</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Wrong location appears</td><td style="padding:10px;">Incorrect coordinate system (or swapped X/Y latitude and longitude)</td><td style="padding:10px;">Verify the source CRS and confirm X = Longitude, Y = Latitude</td></tr>
        <tr><td style="padding:10px;">Distance calculation is incorrect</td><td style="padding:10px;">Unsuitable CRS or angular units (degrees)</td><td style="padding:10px;">Use an appropriate projected CRS (e.g., local UTM zone in metres)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Area calculation is incorrect</td><td style="padding:10px;">Projection distortion or wrong units</td><td style="padding:10px;">Select a suitable CRS for area measurement (e.g., UTM or equal-area CRS)</td></tr>
        <tr><td style="padding:10px;">Layers appear in different positions</td><td style="padding:10px;">Incorrect coordinate transformation or mismatched datums</td><td style="padding:10px;">Check CRS definitions and datum transformation settings</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Missing .prj file / Unknown CRS</td><td style="padding:10px;">CRS definition file was never saved with the shapefile</td><td style="padding:10px;">Assign the known CRS first &mdash; do not reproject an undefined layer</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always assign the missing CRS before reprojecting so you don't apply math to unlabelled numbers.</p>
</div>
HTML;

echo $crs_17;
?>