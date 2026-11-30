<p>
    Georeferencing is the process of aligning a scanned paper map, a historical aerial photo, or an unreferenced drone image to real-world coordinates. 
    This is done by linking known points on the image (control points) to their true locations on the earth.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Add control points accurately</li>
    <li>Choose the right transformation algorithm</li>
    <li>Check the residual error (RMSE)</li>
    <li>Warp the image to create a permanent georeferenced file</li>
</ul>

<h3>Georeferencing steps</h3>
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#282A35; color:white; padding:10px; font-weight:bold;">1. Control Points</div>
        <div style="padding:15px; font-size:14px;">Click features (like road intersections) on the image and enter their real coordinates.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#04AA6D; color:white; padding:10px; font-weight:bold;">2. Transformation</div>
        <div style="padding:15px; font-size:14px;">Polynomial for simple shifts; Thin Plate Spline for highly distorted/curved maps.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#2196F3; color:white; padding:10px; font-weight:bold;">3. Check Error</div>
        <div style="padding:15px; font-size:14px;">Look at the RMSE. If a point has high error, move or delete it.</div>
    </div>
</div>

<h3>Transformation methods</h3>
<ul>
    <li><strong>Linear (Affine):</strong> Shifts, scales, and rotates the image. Keeps straight lines straight.</li>
    <li><strong>Polynomial (1st, 2nd, 3rd order):</strong> Bends the image to match curves and warps.</li>
    <li><strong>Thin Plate Spline (TPS):</strong> Highly flexible. Good for very distorted scans, but can create unnatural warps if overused.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Spread your control points evenly across the map. Putting them all in one corner will result in heavy distortion on the opposite side.</p>
</div>