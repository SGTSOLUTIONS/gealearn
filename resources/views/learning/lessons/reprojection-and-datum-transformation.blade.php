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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Same Datum</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Projection equations only (4326 &rarr; 32644)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Diff Datum</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Helmert 7-param or NTv2 grid shift</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Categorical</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Nearest Neighbour (land-use classes)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Continuous</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Bilinear / Cubic (DEM, temp)</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; e.g. NAD27 &rarr; NAD83 or Everest 1956 &rarr; WGS 84 needs datum shift &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">ogr2ogr -t_srs EPSG:32644 out.gpkg in.gpkg</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">gdalwarp -t_srs EPSG:32644 -r bilinear in.tif out.tif</div>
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