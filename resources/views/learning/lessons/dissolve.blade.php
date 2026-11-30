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
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#282A35; color:white; padding:10px; font-weight:bold;">Before</div>
        <div style="padding:15px; font-size:14px;">24 polygons with a land_use field.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#04AA6D; color:white; padding:10px; font-weight:bold;">Dissolve field</div>
        <div style="padding:15px; font-size:14px;">land_use groups the features.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#2196F3; color:white; padding:10px; font-weight:bold;">After</div>
        <div style="padding:15px; font-size:14px;">3 features, one per class: Residential, Commercial, Park.</div>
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