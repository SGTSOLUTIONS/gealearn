<p>
    Terrain analysis derives new information from a DEM: steepness, direction, shading and roughness.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the main terrain products</li>
    <li>Know where the tools are</li>
    <li>Understand roughness measures</li>
    <li>Prepare the DEM correctly</li>
</ul>

<h3>Products derived from a DEM</h3>
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#282A35; color:white; padding:10px; font-weight:bold;">Slope</div>
        <div style="padding:15px; font-size:14px;">Steepness.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#04AA6D; color:white; padding:10px; font-weight:bold;">Aspect</div>
        <div style="padding:15px; font-size:14px;">Facing direction.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#2196F3; color:white; padding:10px; font-weight:bold;">Hillshade</div>
        <div style="padding:15px; font-size:14px;">Lit relief for display.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#FF9800; color:white; padding:10px; font-weight:bold;">Contours</div>
        <div style="padding:15px; font-size:14px;">Lines of equal height.</div>
    </div>
</div>

<h3>Tools and settings</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Item</th>
            <th style="padding:10px; text-align:left;">Detail</th>
        </tr>
        <tr><td style="padding:10px;">Tools</td><td style="padding:10px;">Raster &gt; Analysis and Raster &gt; Extraction &gt; Contour</td></tr>
        <tr><td style="padding:10px;">Roughness, TRI, TPI</td><td style="padding:10px;">Show how rugged the surface is</td></tr>
        <tr><td style="padding:10px;">DEM CRS</td><td style="padding:10px;">A projected CRS (metres), so horizontal and vertical units match</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Place a semi-transparent coloured DEM over a hillshade for a classic terrain map.</p>
</div>