<p>
    Union combines two layers into one, keeping all areas and splitting features where they overlap.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Describe the three kinds of output piece</li>
    <li>Handle NULL attributes</li>
    <li>Find overlaps inside one layer</li>
    <li>Tell Union from Merge and Dissolve</li>
</ul>

<h3>Pieces in the output</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">A only</div>
        <div class="gx-body">Attributes of layer A; layer B is NULL.</div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">A + B</div>
        <div class="gx-body">The overlap, with both sets of attributes.</div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">B only</div>
        <div class="gx-body">Attributes of layer B; layer A is NULL.</div>
    </div>
</div>

<h3>Union rules</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Question</th>
            <th style="padding:10px; text-align:left;">Answer</th>
        </tr>
        <tr><td style="padding:10px;">Which inputs are allowed?</td><td style="padding:10px;">Both must have the same geometry type (polygon with polygon)</td></tr>
        <tr><td style="padding:10px;">NULL values?</td><td style="padding:10px;">A-only pieces have NULL for layer B because it has nothing there</td></tr>
        <tr><td style="padding:10px;">Overlaps inside one layer?</td><td style="padding:10px;">Leave the overlay layer empty</td></tr>
    </table>
</div>

<h3>Union, Merge or Dissolve?</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Tool</th>
            <th style="padding:10px; text-align:left;">What it does</th>
        </tr>
        <tr><td style="padding:10px;">Union</td><td style="padding:10px;">Splits features at overlaps</td></tr>
        <tr><td style="padding:10px;">Merge</td><td style="padding:10px;">Stacks layers</td></tr>
        <tr><td style="padding:10px;">Dissolve</td><td style="padding:10px;">Joins features by attribute value</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Union is not Merge (stacks layers) and not Dissolve (joins by attribute value).</p>
</div>