<p>
    A Digital Surface Model (DSM) is a raster that shows the height of the very top of everything on the ground: buildings, bridges, trees, and bare earth. It is essentially a "first return" model that captures the skin of the landscape.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Understand what a DSM represents and how it is used</li>
    <li>Differentiate between DSM, DTM, and DEM</li>
    <li>Calculate object heights (nDSM) using a DSM and DTM</li>
    <li>Know how DSMs are generated</li>
</ul>

<h3>Visual Guide: DSM vs. DTM</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">DSM (Top Surface)</div>
        <div class="gx-body">Captures the tops of buildings, trees, and the ground</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">DTM (Bare Earth)</div>
        <div class="gx-body">Ground only, all objects and vegetation removed</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">nDSM = DSM - DTM</div>
        <div class="gx-body">The normalized DSM isolates object heights (Canopy Height Model)</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Surface &rarr; Terrain &rarr; Object Height &rarr;
</div>

<p>
    The diagram illustrates the fundamental relationship between these models. A DSM includes everything (roofs, tree canopies, power lines). A DTM removes all of that to show the bare earth. By subtracting the DTM from the DSM, you get the normalized DSM (nDSM), which tells you exactly how tall every building and tree is.
</p>

<h3>How DSMs are generated</h3>
<ul>
    <li><strong>LiDAR:</strong> The first return of the laser pulse bounces off the top of the canopy or roof.</li>
    <li><strong>Photogrammetry:</strong> A dense point cloud generated from overlapping drone photos forms a surface mesh.</li>
    <li><strong>Radar (InSAR):</strong> Satellites can measure surface elevation over large areas.</li>
</ul>

<h3>Applications of a DSM</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Use Case</th>
            <th style="padding:10px; text-align:left;">How the DSM is used</th>
        </tr>
        <tr><td style="padding:10px;">Telecom & Wind</td><td style="padding:10px;">Checking line-of-sight for cell towers or wind turbine placement.</td></tr>
        <tr><td style="padding:10px;">Solar Potential</td><td style="padding:10px;">Calculating roof tilt and shading from trees or nearby buildings.</td></tr>
        <tr><td style="padding:10px;">Aviation</td><td style="padding:10px;">Creating obstacle maps for flight paths near airports.</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> To extract building heights for a 3D city model, always subtract the DTM from the DSM to create the nDSM.</p>
</div>