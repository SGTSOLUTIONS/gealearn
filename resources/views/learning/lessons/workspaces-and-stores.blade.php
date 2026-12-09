<?php
// Topic 11.3: Workspaces and Stores
$topic_11_3 = <<<'HTML'
<p>
    A workspace groups layers under one name, a store connects to a data source, and a layer is one published dataset.
    This hierarchy shows how one workspace holds stores, each store holds layers, and every layer gets a full name with the workspace first.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain workspace, store and layer</li>
    <li>Name the store types</li>
    <li>Write a full layer name</li>
</ul>

<h3>Visual Guide: The Four Objects</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #1565C0; color: #fff; padding: 6px; font-weight: bold;">Workspace</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Namespace: city</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Store</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Connection: city_db</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Layer</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Dataset: wards</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Style</div>
        <div style="padding: 6px; background: #fff; flex: 1;">How it looks</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Workspace &rarr; Store &rarr; Layer &rarr; Style
</div>

<h3>A workspace, its stores and layers</h3>
<div style="margin: 15px 0; padding: 10px 14px; background: #282A35; color: #fff; border-radius: 4px; font-family: monospace; font-size: 13px; overflow-x:auto;">
    workspace : city<br>
    &nbsp;&nbsp;store : city_db (PostGIS)<br>
    &nbsp;&nbsp;layer : wards<br>
    &nbsp;&nbsp;layer : schools<br>
    &nbsp;&nbsp;store : terrain (GeoTIFF)<br>
    &nbsp;&nbsp;layer : dem<br>
    <strong>full layer names: city:wards city:schools city:dem</strong>
</div>

<h3>Store types</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left; width:35%;">Store type</th>
            <th style="padding:10px; text-align:left; width:65%;">Holds</th>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;"><strong>Data store</strong></td>
            <td style="padding:10px; border:1px solid #ddd;">Vector data: Shapefile, PostGIS, GeoPackage</td>
        </tr>
        <tr style="background:#f9fbfd;">
            <td style="padding:10px; border:1px solid #ddd;"><strong>Coverage store</strong></td>
            <td style="padding:10px; border:1px solid #ddd;">Raster data: GeoTIFF, ImageMosaic</td>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;"><strong>Cascaded store</strong></td>
            <td style="padding:10px; border:1px solid #ddd;">WMS, WMTS or WFS from another server</td>
        </tr>
    </table>
</div>

<ul>
    <li>Use several workspaces to separate projects or teams and to set security rules per workspace; one store can hold many layers.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Plan workspace names first: short, lowercase and without spaces.</p>
</div>
HTML;

echo $topic_11_3;
?>