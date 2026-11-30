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
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#282A35; color:white; padding:10px; font-weight:bold;">Input</div>
        <div style="padding:15px; font-size:14px;">A DEM raster. Ensure it has no gaps or black NoData edges.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#04AA6D; color:white; padding:10px; font-weight:bold;">Interval</div>
        <div style="padding:15px; font-size:14px;">The vertical distance between lines. For a 1:50,000 map, 10m or 20m is standard.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#2196F3; color:white; padding:10px; font-weight:bold;">Output</div>
        <div style="padding:15px; font-size:14px;">A line vector layer with an elevation attribute for labelling.</div>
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