<p>
    Beyond slope and aspect, Digital Elevation Models can be analyzed to reveal ruggedness, curvature, and topographical position. 
    These advanced terrain metrics help analysts understand how water flows, where erosion is likely, and how to classify specific landforms like ridges, valleys, and plateaus.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Understand roughness metrics (TRI, TPI)</li>
    <li>Analyse terrain curvature to find ridges and valleys</li>
    <li>Classify landforms automatically</li>
</ul>

<h3>Terrain products</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">TRI</div>
        <div class="gx-body">Terrain Ruggedness Index. Measures the elevation difference between neighbouring cells. High values mean rough terrain.</div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">TPI</div>
        <div class="gx-body">Topographic Position Index. Compares a cell to the average of its neighbours. Positive = ridges, Negative = valleys.</div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Curvature</div>
        <div class="gx-body">Shows whether the slope is convex (bulging, shedding water), concave (hollow, gathering water), or flat.</div>
    </div>
</div>

<h3>Landform classification</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Metric</th>
            <th style="padding:10px; text-align:left;">High Value</th>
            <th style="padding:10px; text-align:left;">Low Value</th>
        </tr>
        <tr><td style="padding:10px;">TPI</td><td style="padding:10px;">Ridges, hilltops (exposed)</td><td style="padding:10px;">Valleys, depressions (sheltered)</td></tr>
        <tr><td style="padding:10px;">Profile Curvature</td><td style="padding:10px;">Convex slope (accelerating water)</td><td style="padding:10px;">Concave slope (decelerating water)</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Combine TPI and Slope to automatically classify landforms into categories like "steep ridges" or "flat valleys".</p>
</div>