<?php
// CRS Topic 13: CRS Management in QGIS
$crs_13 = <<<'HTML'
<p>
    QGIS maintains a separate CRS for each layer and a master Project CRS shown in the bottom-right status bar. Adding the first layer to a new project sets the default Project CRS, while layer properties show each source CRS. QGIS provides dedicated menu and processing tools to inspect, assign, and reproject vector and raster layers.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Locate Project CRS and Layer CRS</li>
    <li>Execute Assign and Reproject tools in QGIS</li>
</ul>

<h3>Visual Guide: QGIS CRS Controls</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Project CRS</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Bottom-right EPSG or Project Props</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&harr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Inspect Layer</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Layer Props &rarr; Information / Source</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Vector Tools</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Set Layer CRS or Save Features As</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Raster Tools</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Assign Projection or Warp</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; First layer added sets default Project CRS &rarr; Export creates reprojected copy &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Vector &rarr; Data Mgmt &rarr; Reproject Layer</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Raster &rarr; Projections &rarr; Warp</div>
</div>

<h3>QGIS menu paths</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">GIS Task</th>
            <th style="padding:10px; text-align:left;">QGIS Menu Path / Location</th>
        </tr>
        <tr><td style="padding:10px;">Check / Change Project CRS</td><td style="padding:10px;">Click the EPSG button in the bottom-right status bar, or Project Properties &rarr; CRS</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Inspect Layer CRS</td><td style="padding:10px;">Right-click layer &rarr; Properties &rarr; Information / Source</td></tr>
        <tr><td style="padding:10px;">Assign CRS (Vector)</td><td style="padding:10px;">Right-click layer &rarr; Layer CRS &rarr; Set Layer CRS (or Assign Projection tool)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Reproject Layer (Vector)</td><td style="padding:10px;">Right-click layer &rarr; Export &rarr; Save Features As... (select target CRS), or Vector &rarr; Data Management Tools &rarr; Reproject Layer</td></tr>
        <tr><td style="padding:10px;">Assign / Reproject (Raster)</td><td style="padding:10px;">Raster &rarr; Projections &rarr; Assign Projection or Warp (Reproject)</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always inspect Layer CRS in Properties rather than assuming it matches the Project CRS.</p>
</div>
HTML;

echo $crs_13;
?>