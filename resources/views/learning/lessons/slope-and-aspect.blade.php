<p>
    Slope and aspect are fundamental terrain derivatives calculated from a Digital Elevation Model (DEM). 
    Slope describes how steep the terrain is, while aspect defines the compass direction that the slope faces. 
    Together, they are critical for understanding water flow, solar radiation, erosion risk, and land suitability for construction or agriculture.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Understand how slope and aspect are calculated mathematically</li>
    <li>Interpret a slope map to identify flat vs. hazardous areas</li>
    <li>Interpret an aspect map to understand sun exposure and vegetation patterns</li>
    <li>Use slope and aspect together for advanced suitability analysis</li>
</ul>

<h3>Slope and Aspect compared</h3>
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#282A35; color:white; padding:10px; font-weight:bold;">Slope</div>
        <div style="padding:15px; font-size:14px;">
            The steepness of the terrain. Usually measured in degrees (0° to 90°) or percent rise. A slope of 0° is completely flat, while 90° is a vertical cliff.
        </div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#04AA6D; color:white; padding:10px; font-weight:bold;">Aspect</div>
        <div style="padding:15px; font-size:14px;">
            The compass direction the downslope faces. Measured in degrees from North (0° to 360°). Flat areas are assigned a value of -1.
        </div>
    </div>
</div>

<h3>Common uses</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Analysis</th>
            <th style="padding:10px; text-align:left;">Slope</th>
            <th style="padding:10px; text-align:left;">Aspect</th>
        </tr>
        <tr><td style="padding:10px;">Agriculture</td><td style="padding:10px;">Identifies steep areas prone to erosion (e.g., >15°).</td><td style="padding:10px;">Identifies south-facing slopes (in the Northern Hemisphere) for warmer crops.</td></tr>
        <tr><td style="padding:10px;">Construction</td><td style="padding:10px;">Areas >20° are often too steep and expensive to build on.</td><td style="padding:10px;">Determines sun exposure for solar panels or building heating.</td></tr>
        <tr><td style="padding:10px;">Wildfire</td><td style="padding:10px;">Fires spread much faster uphill on steep slopes.</td><td style="padding:10px;">South/West facing slopes are typically drier and burn hotter.</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always calculate slope from a DEM in a projected CRS (metres) to ensure the horizontal and vertical units match.</p>
</div>