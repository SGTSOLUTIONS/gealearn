<?php
// Topic 13.9: Drone Survey Data Integration
$topic_13_9 = <<<'HTML'
<p>Drone surveying captures overlapping aerial photographs to generate precise map products like orthomosaics and 3D models. Using Ground Control Points (GCPs) ensures these highly detailed products are accurately georeferenced for GIS.</p>

<h3>Learning goals</h3>
<ul>
    <li>List drone products</li>
    <li>Explain GCPs and GSD</li>
    <li>Digitise from an image</li>
</ul>



<h3>Main products</h3>
<p>Each product answers a different mapping need.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Orthomosaic</div>
        <div style="padding:15px; text-align:center;">
            <p>Corrected map image (GeoTIFF).</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">DSM</div>
        <div style="padding:15px; text-align:center;">
            <p>Heights including objects.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Point cloud</div>
        <div style="padding:15px; text-align:center;">
            <p>3D points (LAS or LAZ).</p>
        </div>
    </div>
    <div style="border:1px solid #7c3aed; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#7c3aed; color:white; padding:12px; font-weight:bold; text-align:center;">Contours</div>
        <div style="padding:15px; text-align:center;">
            <p>Lines of equal height.</p>
        </div>
    </div>
</div>
<h3>From flight to map</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Plan the flight with high overlap
2. Place and survey ground control points
3. Fly and collect the photos
4. Process the photos into map products
5. Check accuracy and digitise</code></pre>
</div>
<h3>Terms to know</h3>
<p>These two terms control how accurate and detailed the result is.</p>
<ul>
    <li>GCPs are marked points with surveyed coordinates.</li>
    <li>GSD is the size of one pixel on the ground, for example 3 cm.</li>
</ul>

<h3>Flight planning, rules and photogrammetry</h3>
<ul>
    <li><strong>Flight planning</strong> – choosing height, speed and path before take-off. Good planning ensures enough photo overlap and efficient use of battery power.</li>
    <li><strong>Airspace rules</strong> – permissions and no-fly zones that apply to drone flights. Operators should check the latest official rules and maps before every flight.</li>
    <li><strong>Photogrammetry</strong> – measuring positions and shapes from overlapping photographs. Matching the same features in several photos allows 3D positions to be calculated.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Place GCPs around the edge and in the middle of the survey area.</p>
</div>
HTML;
echo $topic_13_9;
?>