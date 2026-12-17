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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Merge Vector Layers</div>
        <div class="gx-body">Vector &gt; Data Management Tools. Stacks several layers of the same type into one.</div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Merge Selected Features</div>
        <div class="gx-body">Edit &gt; Edit Geometry. Joins features inside one layer.</div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Split Features</div>
        <div class="gx-body">Edit &gt; Edit Geometry. With editing on, draw a line across the feature.</div>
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