<p>
    Intersection is a GIS overlay operation that combines two or more spatial layers and retains only the overlapping geographic areas, along with the attribute information from the input layers.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain what Intersection keeps</li>
    <li>Know the attributes of the output</li>
    <li>Predict the output geometry type</li>
    <li>Update area fields afterwards</li>
</ul>

<h3>Layers and output</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Layer A</div>
        <div class="gx-body">Two zones, A1 and A2.</div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Layer B</div>
        <div class="gx-body">The layer it overlaps.</div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Output</div>
        <div class="gx-body">Overlap only; each piece carries attributes of both layers.</div>
    </div>
</div>

<h3>What Intersection does</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Question</th>
            <th style="padding:10px; text-align:left;">Answer</th>
        </tr>
        <tr><td style="padding:10px;">What is kept?</td><td style="padding:10px;">Only the areas where two layers overlap</td></tr>
        <tr><td style="padding:10px;">Outside the overlap?</td><td style="padding:10px;">Discarded</td></tr>
        <tr><td style="padding:10px;">Output attributes?</td><td style="padding:10px;">From both layers (unlike Clip)</td></tr>
        <tr><td style="padding:10px;">Output geometry type?</td><td style="padding:10px;">The simpler input type: line with polygon gives lines</td></tr>
        <tr><td style="padding:10px;">Example</td><td style="padding:10px;">Land use and a flood zone give the land use inside the flood zone</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> After an intersection recalculate area fields – the copied values still describe the old shapes.</p>
</div>