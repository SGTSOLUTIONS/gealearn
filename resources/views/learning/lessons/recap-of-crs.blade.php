<?php
// CRS Topic 19: Quick Knowledge Check & Recap
$crs_19 = <<<'HTML'
<p>
    This recap reviews core CRS concepts, coordinate units, EPSG codes, and reprojection through a five-question check. The answer key lets you verify definitions, coordinate types, metric units, WGS 84, and reprojection behavior. Hands-on practice tasks reinforce inspecting layers, finding UTM zones, repairing CRSs, and preparing overlays.
</p>

<h3>Visual Guide: Self-Check &amp; Practice Flow</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Quiz (1&ndash;5)</div>
        <div class="gx-body">CRS, GCS, units, WGS 84 &amp; reproject</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Answer Key</div>
        <div class="gx-body">1-A, 2-B, 3-B, 4-B, 5-B</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 UTM &amp; Repair</div>
        <div class="gx-body">Calc UTM, Assign CRS &amp; Reproject</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Overlay Prep</div>
        <div class="gx-body">Align 4326 roads to 32644 layers</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Answer all 5 questions first &rarr; Verify against key &rarr; Complete hands-on checklist &rarr;
</div>

<h3>Knowledge check questions</h3>
<ul>
    <li><strong>1. What does CRS stand for?</strong> A. Coordinate Reference System &nbsp;|&nbsp; B. Computer Reference System &nbsp;|&nbsp; C. Coordinate Road System</li>
    <li><strong>2. Which coordinates are used in a Geographic Coordinate System?</strong> A. Easting and Northing &nbsp;|&nbsp; B. Latitude and Longitude &nbsp;|&nbsp; C. Length and Width</li>
    <li><strong>3. Which unit is commonly used in a projected CRS?</strong> A. Degrees &nbsp;|&nbsp; B. Metres &nbsp;|&nbsp; C. Litres</li>
    <li><strong>4. What is the EPSG code for WGS 84?</strong> A. EPSG:32644 &nbsp;|&nbsp; B. EPSG:4326 &nbsp;|&nbsp; C. EPSG:32645</li>
    <li><strong>5. What does reprojecting a layer do?</strong> A. Deletes the coordinates &nbsp;|&nbsp; B. Converts coordinates into another CRS &nbsp;|&nbsp; C. Changes the layer colour</li>
</ul>

<h3>Answer key &amp; practice checklist</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Section</th>
            <th style="padding:10px; text-align:left;">Details</th>
        </tr>
        <tr><td style="padding:10px;">Answer Key</td><td style="padding:10px;">1-A (Coordinate Reference System); 2-B (Latitude and Longitude); 3-B (Metres); 4-B (EPSG:4326); 5-B (Converts coordinates into another CRS)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Practice 1</td><td style="padding:10px;">Inspect and record the CRS, datum, and measurement units of three different GIS layers</td></tr>
        <tr><td style="padding:10px;">Practice 2</td><td style="padding:10px;">Calculate the UTM zone and EPSG code for a project location of your choice</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Practice 3</td><td style="padding:10px;">Repair a layer with a missing CRS using Assign CRS, then convert it to a local UTM zone using Reproject Layer</td></tr>
        <tr><td style="padding:10px;">Practice 4</td><td style="padding:10px;">Reproject a road layer (EPSG:4326) to match ward and building layers (EPSG:32644) before running an overlay operation</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Practice each workflow on real sample layers until checking and matching CRSs becomes automatic.</p>
</div>
HTML;

echo $crs_19;
?>