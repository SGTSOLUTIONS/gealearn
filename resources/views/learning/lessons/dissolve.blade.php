<p>
    Dissolve merges features that share the same attribute value into one feature and removes the borders between them.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Dissolve features by an attribute</li>
    <li>Understand the output rows</li>
    <li>Use Keep disjoint features separate</li>
    <li>Sum numbers while dissolving</li>
</ul>

<h3>Before and after</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Before</div>
        <div class="gx-body">24 polygons with a land_use field.</div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Dissolve field</div>
        <div class="gx-body">land_use groups the features.</div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">After</div>
        <div class="gx-body">3 features, one per class: Residential, Commercial, Park.</div>
    </div>
</div>

<h3>Dissolve settings</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Setting</th>
            <th style="padding:10px; text-align:left;">Meaning</th>
        </tr>
        <tr><td style="padding:10px;">Dissolve field</td><td style="padding:10px;">The attribute that groups features; empty merges everything</td></tr>
        <tr><td style="padding:10px;">Output rows</td><td style="padding:10px;">One per unique value</td></tr>
        <tr><td style="padding:10px;">Keep disjoint features separate</td><td style="padding:10px;">Creates separate parts instead of one multipart feature</td></tr>
        <tr><td style="padding:10px;">Tool</td><td style="padding:10px;">Vector &gt; Geoprocessing Tools &gt; Dissolve</td></tr>
    </table>
</div>

<h3>Adding up numbers</h3>
<ul>
    <li>Use the Aggregate tool to sum a number, such as population, while dissolving.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> To add up a number (such as population) while dissolving, use the Aggregate tool.</p>
</div>