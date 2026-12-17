{{-- resources/views/learning/lessons/12-17-recap.blade.php --}}
{{-- CONTENT ONLY --}}

<p>
    In this module, we explored the fundamentals of 3D GIS development. Its 17 lessons cover the tools and workflows you will meet in almost every 3D GIS project, from photogrammetry and point clouds to database design and web viewers. This recap pulls them together into five groups, gives you a practice checklist, and points to what comes next.
</p>

<h2>Learning goals</h2>
<ul>
    <li>See how the 17 lessons fit into five 3D GIS groups</li>
    <li>Recall the one-line job of each 3D concept and tool</li>
    <li>Work through a practice checklist that touches every group</li>
</ul>

<h2>Visual Guide: The Five Groups at a Glance</h2>

<div class="gx-flow">

    <div class="gx-card gx-c1">
        <div class="gx-head">1 Capture &amp; Models</div>
        <div style="padding: 8px; text-align: left; font-size: 11px; line-height: 1.6;">
            13.1 Photogrammetry<br>
            13.2 Point Clouds<br>
            13.3 3D Meshes<br>
            13.4 BIM / CAD Import
        </div>
    </div>

    <div class="gx-arrow">&rarr;</div>

    <div class="gx-card gx-c2">
        <div class="gx-head">2 Data &amp; Storage</div>
        <div style="padding: 8px; text-align: left; font-size: 11px; line-height: 1.6;">
            13.5 3D Database Design<br>
            13.6 3D Geometries<br>
            13.7 Indexing 3D Data<br>
            13.8 Coordinate Systems
        </div>
    </div>

    <div class="gx-arrow">&rarr;</div>

    <div class="gx-card gx-c3">
        <div class="gx-head">3 3D Analysis</div>
        <div style="padding: 8px; text-align: left; font-size: 11px; line-height: 1.6;">
            13.9 3D Spatial Queries<br>
            13.10 Line-of-Sight<br>
            13.11 Volume Calculations<br>
            13.12 3D Intersections
        </div>
    </div>

    <div class="gx-arrow">&rarr;</div>

    <div class="gx-card gx-c4">
        <div class="gx-head">4 Web &amp; Dashboards</div>
        <div style="padding: 8px; text-align: left; font-size: 11px; line-height: 1.6;">
            13.13 3D Web Viewers<br>
            13.14 CesiumJS Integration<br>
            13.15 3D Dashboard UI<br>
            13.16 Interactive 3D Tools
        </div>
    </div>

    <div class="gx-arrow">&rarr;</div>

    <div class="gx-card gx-c5">
        <div class="gx-head">5 Performance</div>
        <div style="padding: 8px; text-align: left; font-size: 11px; line-height: 1.6;">
            13.17 Performance Optimization<br>
            &bull; LOD (Level of Detail)<br>
            &bull; 3D Tiling<br>
            &bull; Data Compression
        </div>
    </div>

</div>

<div class="gx-caption">
    Capture &rarr; Storage &rarr; 3D Analysis &rarr; Web Dashboard &rarr; Optimization
</div>

<p>
    The diagram maps the 3D GIS workflow into five practical families, so you can see where each lesson sits from raw data capture to a smooth, optimized web application.
</p>

<h2>Key Points (Q&amp;A)</h2>
<ul>
    <li><strong>What does the capture and models group do?</strong> Photogrammetry and point clouds turn 2D photos and laser scans into 3D data, while meshes and BIM/CAD imports bring external models into the GIS environment.</li>
    <li><strong>What does the data and storage group do?</strong> 3D database design structures spatial schemas, 3D geometries and indexing keep queries fast, and coordinate systems ensure models, point clouds and base maps align.</li>
    <li><strong>What does the 3D analysis group do?</strong> 3D spatial queries test line-of-sight, calculate volumes, and find 3D intersections directly in space.</li>
    <li><strong>What does the web and dashboards group do?</strong> 3D web viewers and CesiumJS integration display globes in the browser, while dashboard UI and interactive tools let users explore the data.</li>
    <li><strong>What does the performance group do?</strong> LOD, 3D tiling, and data reduction keep frame rates smooth and load times fast for heavy 3D datasets.</li>
    <li><strong>Which concept should I focus on first?</strong> Data size matters &rarr; plan optimization (tiling, compression, LOD) from day one; coordinate systems are critical &rarr; align all 3D data in the same spatial reference system; database to viewer pipeline &rarr; understand how 3D data moves from PostGIS to CesiumJS.</li>
</ul>

<h2>Practice Checklist</h2>
<div style="border: 2px solid #04AA6D; border-radius: 6px; padding: 12px; margin: 20px 0; background: #fff; font-size: 12px;">
    <ol style="margin: 0; padding-left: 20px; line-height: 1.8;">
        <li>Convert a set of 2D photos or sample scans into a 3D mesh or point cloud.</li>
        <li>Import a BIM or CAD model and verify its coordinate system against your base map.</li>
        <li>Store a 3D geometry in PostGIS and create a spatial index for it.</li>
        <li>Write one 3D spatial query (e.g., line-of-sight or volume calculation).</li>
        <li>Load your 3D data into CesiumJS and move the camera to a target location.</li>
        <li>Apply 3D tiling, LOD, or compression and compare the loading speed.</li>
        <li>Check that every 3D dataset shares the same spatial reference system before combining them.</li>
    </ol>
</div>

<div class="tip">
    <p style="margin:0"><strong>Tip:</strong> Treat 3D GIS as a pipeline, not a single tool. Plan for optimization from the very beginning, and always check the coordinate alignment and frame rate before you trust the result.</p>
</div>
