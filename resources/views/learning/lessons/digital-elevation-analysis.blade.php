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
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#282A35; color:white; padding:10px; font-weight:bold;">TRI</div>
        <div style="padding:15px; font-size:14px;">Terrain Ruggedness Index. Measures the elevation difference between neighbouring cells. High values mean rough terrain.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#04AA6D; color:white; padding:10px; font-weight:bold;">TPI</div>
        <div style="padding:15px; font-size:14px;">Topographic Position Index. Compares a cell to the average of its neighbours. Positive = ridges, Negative = valleys.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#2196F3; color:white; padding:10px; font-weight:bold;">Curvature</div>
        <div style="padding:15px; font-size:14px;">Shows whether the slope is convex (bulging, shedding water), concave (hollow, gathering water), or flat.</div>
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