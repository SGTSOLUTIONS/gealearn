<?php
// Topic 13.13: Building Footprint Mapping
$topic_13_13 = <<<'HTML'
<p>Building footprint mapping extracts the precise 2D outline of structures from aerial imagery, drones, or LiDAR. These footprints are essential for urban planning, property tax assessment, and emergency response.</p>

<h3>Learning goals</h3>
<ul>
    <li>Digitise building outlines</li>
    <li>Keep shapes simple</li>
    <li>Link a footprint to an address</li>
</ul>



<h3>Footprint properties</h3>
<p>A good building footprint is simple, accurate, and linked to the right record.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Outline</div>
        <div class="gx-body">
            <p>The 2D shape of the building.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Height</div>
        <div class="gx-body">
            <p>Often stored as an attribute.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Use type</div>
        <div class="gx-body">
            <p>Residential, commercial.</p>
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Address</div>
        <div class="gx-body">
            <p>Links the map to records.</p>
        </div>
    </div>
</div>
<h3>Drawing a footprint</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Load the high-resolution image
2. Create a new polygon layer
3. Trace the building outline
4. Square the corners using tools
5. Enter the building details</code></pre>
</div>
<h3>Quality rules</h3>
<p>Bad footprints make spatial analysis unreliable, so follow these rules.</p>
<ul>
    <li>Do not trace shadows or ground features as buildings.</li>
    <li>Square corners where the building is rectangular; avoid jagged lines.</li>
    <li>Ensure each footprint falls within the correct parcel boundary.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Use LiDAR or drone imagery for the most accurate building footprints and heights.</p>
</div>
HTML;
echo $topic_13_13;
?>