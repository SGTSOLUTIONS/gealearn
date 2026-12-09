<?php
// Topic 12.17: Module 12 Recap
$topic_12_17 = <<<'HTML'
<p>
    This module covered 3D GIS, from the fundamental concepts of height and coordinates to building interactive 3D scenes with CesiumJS.
    It explored the data formats, tiling standards, photogrammetry workflows, database design, and performance optimization needed for modern 3D web mapping.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Recall core 3D concepts and formats</li>
    <li>Understand the CesiumJS ecosystem</li>
    <li>Plan a complete 3D GIS workflow</li>
</ul>

<h3>Visual Guide: The 3D GIS Workflow</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Capture</div>
        <div style="padding: 6px; background: #fff; flex: 1;">LiDAR, photos, footprints</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Process</div>
        <div style="padding: 6px; background: #fff; flex: 1;">glTF, CityGML, meshes</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Stream</div>
        <div style="padding: 6px; background: #fff; flex: 1;">3D Tiles tileset.json</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 View</div>
        <div style="padding: 6px; background: #fff; flex: 1;">CesiumJS Web Viewer</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Capture &rarr; Process &rarr; Stream &rarr; View
</div>

<h3>Key takeaways</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left; width:35%;">Area</th>
            <th style="padding:10px; text-align:left; width:65%;">What to remember</th>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;">Concepts</td>
            <td style="padding:10px; border:1px solid #ddd;">Height (Z), ellipsoid vs geoid, native 3D coordinates</td>
        </tr>
        <tr style="background:#f9fbfd;">
            <td style="padding:10px; border:1px solid #ddd;">Formats</td>
            <td style="padding:10px; border:1px solid #ddd;">glTF/GLB for models, LAS for point clouds, 3D Tiles for streaming</td>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;">CesiumJS</td>
            <td style="padding:10px; border:1px solid #ddd;">Viewer, Camera, Terrain, Entities vs Primitives</td>
        </tr>
        <tr style="background:#f9fbfd;">
            <td style="padding:10px; border:1px solid #ddd;">Performance</td>
            <td style="padding:10px; border:1px solid #ddd;">LOD, geometric error, data streaming, KTX2 textures</td>
        </tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Start your 3D projects with a small area (one neighborhood or campus) using LOD1 models and a basic terrain. It helps you master the toolchain before scaling up to a whole city.</p>
</div>
HTML;

echo $topic_12_17;
?>