<p>
    Contours are vector lines that connect points of equal elevation. They are one of the most traditional and effective ways to represent 3D terrain on a 2D map. 
    Generating contours from a DEM converts continuous raster elevation data into discrete, easy-to-read line features.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Generate contour lines from a raster DEM</li>
    <li>Choose a sensible contour interval based on map scale</li>
    <li>Style index contours differently from regular contours</li>
</ul>

<h3>Contour settings</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Input</div>
        <div class="gx-body">A DEM raster. Ensure it has no gaps or black NoData edges.</div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Interval</div>
        <div class="gx-body">The vertical distance between lines. For a 1:50,000 map, 10m or 20m is standard.</div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Output</div>
        <div class="gx-body">A line vector layer with an elevation attribute for labelling.</div>
    </div>
</div>

<h3>Reading contours</h3>
<ul>
    <li><strong>Close together:</strong> Indicates a steep slope or cliff.</li>
    <li><strong>Wide apart:</strong> Indicates flat ground or a gentle valley.</li>
    <li><strong>V-shape pointing uphill:</strong> Indicates a valley or stream.</li>
    <li><strong>V-shape pointing downhill:</strong> Indicates a ridge or spur.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use a wider interval for flat areas (like 50m) and a narrower interval (like 5m) for highly detailed, steep terrain.</p>
</div>