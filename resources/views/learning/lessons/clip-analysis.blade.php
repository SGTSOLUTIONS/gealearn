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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Input layer</div>
        <div class="gx-body">The layer you cut.</div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Clip layer (mask)</div>
        <div class="gx-body">The cookie-cutter shape.</div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Output</div>
        <div class="gx-body">Only the part inside the mask is kept.</div>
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