<p>
    Buffer analysis creates a zone around a point, line or polygon at a specified distance to identify nearby features and analyse their proximity.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Create buffers around points, lines and polygons</li>
    <li>Set the distance in the right units</li>
    <li>Use a variable distance</li>
    <li>Name typical uses of buffers</li>
</ul>

<h3>Buffer types</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Point buffer</div>
        <div class="gx-body">A circle around each point.</div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Line buffer</div>
        <div class="gx-body">A zone on both sides of the line.</div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Polygon buffer</div>
        <div class="gx-body">A zone around the outline.</div>
    </div>
</div>

<h3>Buffer settings</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Setting</th>
            <th style="padding:10px; text-align:left;">Meaning</th>
        </tr>
        <tr><td style="padding:10px;">Distance</td><td style="padding:10px;">In CRS units: use a metre-based CRS, not degrees</td></tr>
        <tr><td style="padding:10px;">Variable distance</td><td style="padding:10px;">Use a field or expression, e.g. road width by road type</td></tr>
        <tr><td style="padding:10px;">Segments</td><td style="padding:10px;">How smooth the rounded corners are</td></tr>
        <tr><td style="padding:10px;">Dissolve result</td><td style="padding:10px;">Merges overlapping buffers</td></tr>
        <tr><td style="padding:10px;">Tool</td><td style="padding:10px;">Vector &gt; Geoprocessing Tools &gt; Buffer</td></tr>
    </table>
</div>

<h3>Typical uses</h3>
<ul>
    <li>Sites within 500 m of a river.</li>
    <li>Noise zones around roads and airports.</li>
    <li>Safety distances around hazards.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Buffering in lat/long gives distorted shapes – reproject to a metre-based CRS first.</p>
</div>