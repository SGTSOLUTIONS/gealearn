<p>
    Merge joins layers or features together; split cuts one feature into several.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Merge layers of the same type</li>
    <li>Merge selected features</li>
    <li>Split a feature with a line</li>
    <li>Work safely on a copy</li>
</ul>

<h3>Merge and split tools</h3>
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#282A35; color:white; padding:10px; font-weight:bold;">Merge Vector Layers</div>
        <div style="padding:15px; font-size:14px;">Vector &gt; Data Management Tools. Stacks several layers of the same type into one.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#04AA6D; color:white; padding:10px; font-weight:bold;">Merge Selected Features</div>
        <div style="padding:15px; font-size:14px;">Edit &gt; Edit Geometry. Joins features inside one layer.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#2196F3; color:white; padding:10px; font-weight:bold;">Split Features</div>
        <div style="padding:15px; font-size:14px;">Edit &gt; Edit Geometry. With editing on, draw a line across the feature.</div>
    </div>
</div>

<h3>Working safely</h3>
<ul>
    <li>Merge uses no attribute rule – unlike Dissolve, which joins by value.</li>
    <li>Edits are permanent once saved, so work on a copy.</li>
    <li>Recalculate area and length fields afterwards.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Recalculate area and length fields after any merge or split.</p>
</div>