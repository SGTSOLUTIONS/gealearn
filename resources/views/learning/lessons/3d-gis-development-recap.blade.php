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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Capture</div>
        <div class="gx-body">LiDAR, photos, footprints</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Process</div>
        <div class="gx-body">glTF, CityGML, meshes</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Stream</div>
        <div class="gx-body">3D Tiles tileset.json</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 View</div>
        <div class="gx-body">CesiumJS Web Viewer</div>
    </div>
</div>
<div class="gx-caption">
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