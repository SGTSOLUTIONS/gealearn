<p>
    LiDAR (Light Detection and Ranging) fires laser pulses and measures their return time to create a precise 3D point cloud of the surface.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Understand how LiDAR measures distance</li>
    <li>Know what a point cloud is and its common file formats</li>
    <li>Identify the products derived from LiDAR data</li>
</ul>

<h3>Visual Guide: LiDAR Returns and Point Cloud</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Laser Pulse</div>
        <div class="gx-body">Sent from aircraft to ground</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Multiple Returns</div>
        <div class="gx-body">First return = canopy top, Last return = ground</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Distance Calc</div>
        <div class="gx-body">Speed of light x time / 2</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Point Cloud</div>
        <div class="gx-body">x, y, z + intensity/classification</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Emit &rarr; Reflect &rarr; Calculate &rarr; Store &rarr;
</div>

<p>
    The diagram shows how a single laser pulse can produce multiple returns. The first return hits the top of the canopy, while the last return reaches the ground. The point cloud stores x, y, z coordinates plus attributes like intensity and classification. Point density limits how detailed your elevation model can be.
</p>

<h3>Key formats and products</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Item</th>
            <th style="padding:10px; text-align:left;">Detail</th>
        </tr>
        <tr><td style="padding:10px;">Formats</td><td style="padding:10px;">LAS and the compressed LAZ</td></tr>
        <tr><td style="padding:10px;">Products</td><td style="padding:10px;">DSM, DTM, canopy height, contours, building footprints, and 3D models</td></tr>
        <tr><td style="padding:10px;">Point density</td><td style="padding:10px;">Measured in points per square metre; limits the level of detail</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Check the point density (points per square metre); it limits how detailed your elevation model can be.</p>
</div>