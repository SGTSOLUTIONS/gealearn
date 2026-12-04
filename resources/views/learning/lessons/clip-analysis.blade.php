<p>
    Clip is a GIS overlay operation that cuts one input layer using the boundary of another layer (mask layer), retaining only the features or portions of features that fall within the mask boundary.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain input and mask layers</li>
    <li>Know whose attributes are kept</li>
    <li>Clip vector and raster data</li>
    <li>Clip data early for speed</li>
</ul>

<h3>Clip inputs and output</h3>
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#282A35; color:white; padding:10px; font-weight:bold;">Input layer</div>
        <div style="padding:15px; font-size:14px;">The layer you cut.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#04AA6D; color:white; padding:10px; font-weight:bold;">Clip layer (mask)</div>
        <div style="padding:15px; font-size:14px;">The cookie-cutter shape.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#2196F3; color:white; padding:10px; font-weight:bold;">Output</div>
        <div style="padding:15px; font-size:14px;">Only the part inside the mask is kept.</div>
    </div>
</div>

<h3>How Clip behaves</h3>
<ul>
    <li>Only the input layer's attributes are kept; the mask's attributes are discarded.</li>
    <li>Features crossing the mask edge are physically cut, not just selected.</li>
    <li>The raster version is Raster &gt; Extraction &gt; Clip Raster by Mask Layer.</li>
    <li>Smaller data makes every later tool run faster.</li>
</ul>
<h3>Example</h3>
<ul>
    <li>Clipping a road network layer using a village boundary to display only the roads located within that village.</li>
</ul>
<h3>Remember</h3>
<ul>
    <li>Clip = Input Layer + Mask Boundary = Selected Area Only.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Clip data to your study area early – every later tool runs faster.</p>
</div>