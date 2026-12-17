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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1. Control Points</div>
        <div class="gx-body">Click features (like road intersections) on the image and enter their real coordinates.</div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2. Transformation</div>
        <div class="gx-body">Polynomial for simple shifts; Thin Plate Spline for highly distorted/curved maps.</div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3. Check Error</div>
        <div class="gx-body">Look at the RMSE. If a point has high error, move or delete it.</div>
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