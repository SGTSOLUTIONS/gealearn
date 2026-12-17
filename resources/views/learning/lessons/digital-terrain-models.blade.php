<p>
    A Digital Terrain Model (DTM) represents the bare-earth surface. It is created by taking a surface model (like a LiDAR point cloud) and mathematically removing all buildings, trees, and other above-ground objects.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Understand how a DTM is created from point cloud data</li>
    <li>Know the difference between ground filtering and interpolation</li>
    <li>Identify applications where a DTM is essential</li>
    <li>Understand why hydrology requires a DTM</li>
</ul>

<h3>Visual Guide: From Points to a DTM</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Classify</div>
        <div class="gx-body">Separate ground points from vegetation and buildings</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Keep Ground</div>
        <div class="gx-body">Throw away all non-ground points (roofs, canopy)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Interpolate</div>
        <div class="gx-body">Fill the gaps between points using TIN, IDW, or Kriging</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Verify</div>
        <div class="gx-body">Check a profile across a building to ensure the roof is gone</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Filter &rarr; Select &rarr; Surface &rarr; Verify &rarr;
</div>

<p>
    The diagram shows the process of creating a DTM from LiDAR. Algorithms (like the Cloth Simulation Filter) separate the ground from objects. Only the ground points are kept and interpolated into a continuous raster. A DTM is absolutely essential for hydrology and flood models, because water flows over the bare ground, not over roofs and treetops.
</p>

<h3>Filtering and Interpolation</h3>
<ul>
    <li><strong>Ground filtering:</strong> Algorithms like CSF (Cloth Simulation Filter) or progressive morphological filters identify which points are the actual ground.</li>
    <li><strong>Interpolation:</strong> Since ground points might be sparse in forests, the software creates a continuous surface using TIN (Triangulated Irregular Network), IDW, or Kriging.</li>
</ul>

<h3>DTM vs. DSM Applications</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Model</th>
            <th style="padding:10px; text-align:left;">Best for</th>
        </tr>
        <tr><td style="padding:10px;">DTM (Bare Earth)</td><td style="padding:10px;">Hydrology, flood modeling, slope analysis, engineering design.</td></tr>
        <tr><td style="padding:10px;">DSM (Top Surface)</td><td style="padding:10px;">3D city models, viewshed analysis, telecom line-of-sight.</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always check a DTM by drawing a profile line across a building or forest. If the line jumps over the roof or canopy, the ground filtering failed.</p>
</div>