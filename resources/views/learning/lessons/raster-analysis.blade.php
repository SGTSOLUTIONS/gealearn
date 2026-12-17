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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Local</div>
        <div class="gx-body">Each cell alone: reclassify, calculator.</div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Focal</div>
        <div class="gx-body">A cell and its neighbours: smoothing, slope.</div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Zonal</div>
        <div class="gx-body">Cells inside a zone: mean elevation per ward.</div>
    </div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Global</div>
        <div class="gx-body">The whole raster: distance surfaces.</div>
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