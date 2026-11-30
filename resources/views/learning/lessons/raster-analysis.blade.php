<p>
    Raster analysis works on grids of cells. Tools differ in how many cells they use for each result cell.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Tell local, focal, zonal and global operations apart</li>
    <li>Name the main raster tools</li>
    <li>Prepare input rasters</li>
    <li>Choose a resampling method</li>
</ul>

<h3>Four kinds of operation</h3>
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#282A35; color:white; padding:10px; font-weight:bold;">Local</div>
        <div style="padding:15px; font-size:14px;">Each cell alone: reclassify, calculator.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#04AA6D; color:white; padding:10px; font-weight:bold;">Focal</div>
        <div style="padding:15px; font-size:14px;">A cell and its neighbours: smoothing, slope.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#2196F3; color:white; padding:10px; font-weight:bold;">Zonal</div>
        <div style="padding:15px; font-size:14px;">Cells inside a zone: mean elevation per ward.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#FF9800; color:white; padding:10px; font-weight:bold;">Global</div>
        <div style="padding:15px; font-size:14px;">The whole raster: distance surfaces.</div>
    </div>
</div>

<h3>Main tools</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Tool</th>
            <th style="padding:10px; text-align:left;">Use</th>
        </tr>
        <tr><td style="padding:10px;">Raster Calculator</td><td style="padding:10px;">Maths and logic on cells</td></tr>
        <tr><td style="padding:10px;">Reclassify by table</td><td style="padding:10px;">Group values into classes</td></tr>
        <tr><td style="padding:10px;">Zonal statistics</td><td style="padding:10px;">Summarise cells per polygon</td></tr>
        <tr><td style="padding:10px;">Raster proximity</td><td style="padding:10px;">Distance surfaces</td></tr>
    </table>
</div>

<h3>Preparing rasters</h3>
<ul>
    <li>Input rasters should share the same CRS, extent and cell size.</li>
    <li>Resampling: nearest neighbour for categories, bilinear for continuous values.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Resampling: nearest neighbour for categories, bilinear for continuous values.</p>
</div>