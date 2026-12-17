<?php
// CRS Topic 15: Reprojection and Datum Transformation
$crs_15 = <<<'HTML'
<p>
    Reprojecting across different datums applies a datum transformation (such as Helmert or NTv2) alongside projection math. Command-line tools like ogr2ogr and gdalwarp support scripted vector and raster reprojection workflows. Use Nearest Neighbour for categorical rasters and Bilinear or Cubic resampling for continuous surfaces.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Understand datum shifts</li>
    <li>Select appropriate raster resampling methods</li>
</ul>

<h3>Visual Guide: Datum Shifts, GDAL &amp; Resampling</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Same Datum</div>
        <div class="gx-body">Projection equations only (4326 &rarr; 32644)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Diff Datum</div>
        <div class="gx-body">Helmert 7-param or NTv2 grid shift</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Categorical</div>
        <div class="gx-body">Nearest Neighbour (land-use classes)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Continuous</div>
        <div class="gx-body">Bilinear / Cubic (DEM, temp)</div>
    </div>
</div>

<div class="gx-caption">
    &larr; e.g. NAD27 &rarr; NAD83 or Everest 1956 &rarr; WGS 84 needs datum shift &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">ogr2ogr -t_srs EPSG:32644 out.gpkg in.gpkg</div>
    <div class="gx-chip">gdalwarp -t_srs EPSG:32644 -r bilinear in.tif out.tif</div>
</div>

<h3>Transformation &amp; resampling guide</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Scenario</th>
            <th style="padding:10px; text-align:left;">Recommended Method / Command</th>
        </tr>
        <tr><td style="padding:10px;">Shared datum (e.g., WGS 84 geographic to WGS 84 / UTM 44N)</td><td style="padding:10px;">Projection equations only</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Different datums (e.g., NAD27 to NAD83, Everest 1956 to WGS 84)</td><td style="padding:10px;">7-parameter Helmert transformation or NTv2 grid shift</td></tr>
        <tr><td style="padding:10px;">Discrete categorical rasters (land-use classes)</td><td style="padding:10px;">Nearest Neighbour resampling</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Continuous surfaces (elevation or temperature)</td><td style="padding:10px;">Bilinear or Cubic interpolation</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use Nearest Neighbour for classes so new interpolated category values are never invented.</p>
</div>
HTML;

echo $crs_15;
?>