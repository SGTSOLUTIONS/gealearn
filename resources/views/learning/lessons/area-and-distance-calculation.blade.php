<p>
    GIS can calculate lengths, areas and perimeters for every feature and store them as attributes.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Calculate area, length and perimeter</li>
    <li>Convert to hectares and kilometres</li>
    <li>Choose between $area and area($geometry)</li>
    <li>Name calculated fields clearly</li>
</ul>

<h3>Calculated fields in the attribute table</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">id</th>
            <th style="padding:10px; text-align:left;">name</th>
            <th style="padding:10px; text-align:left;">area_ha</th>
            <th style="padding:10px; text-align:left;">perim_km</th>
        </tr>
        <tr><td style="padding:10px;">1</td><td style="padding:10px;">Plot A</td><td style="padding:10px;">8.5</td><td style="padding:10px;">1.2</td></tr>
        <tr><td style="padding:10px;">2</td><td style="padding:10px;">Plot B</td><td style="padding:10px;">12.3</td><td style="padding:10px;">1.6</td></tr>
        <tr><td style="padding:10px;">3</td><td style="padding:10px;">Plot C</td><td style="padding:10px;">5.1</td><td style="padding:10px;">0.9</td></tr>
        <tr><td style="padding:10px;">4</td><td style="padding:10px;">Plot D</td><td style="padding:10px;">9.8</td><td style="padding:10px;">1.4</td></tr>
    </table>
</div>

<h3>Field Calculator expressions</h3>
<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">Field Calculator</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>$area / 10000      -- hectares
$perimeter / 1000  -- kilometres
$length / 1000     -- kilometres for lines</code></pre>
</div>

<h3>Good practice</h3>
<ul>
    <li><code>$area</code> follows the project ellipsoid; <code>area($geometry)</code> is flat, in CRS units.</li>
    <li>Set the ellipsoid and units in Project › Properties › General.</li>
    <li>Add Geometry Attributes writes values into a new layer without editing the source.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Name fields with their unit, for example area_ha or length_km.</p>
</div>