<p>
    A spatial query is a GIS operation that selects geographic features based on their spatial relationships or locations in relation to other geographic features or layers..
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain the five spatial relations</li>
    <li>Use Select by Location</li>
    <li>Choose how the selection is applied</li>    
    <li>Combine spatial and attribute queries</li>
</ul>

<h3>Spatial relations</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Intersects</div>
        <div class="gx-body">Features share a common location</div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Within</div>
        <div class="gx-body">One feature is inside another</div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Contains</div>
        <div class="gx-body">One feature includes another</div>
    </div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Touches</div>
        <div class="gx-body">Features meet at their boundaries</div>
    </div>
    <div class="gx-card gx-c5">
        <div class="gx-head">Overlaps</div>
        <div class="gx-body">Features partially share an area</div>
    </div>
</div>

<h3>Select by Location</h3>
<ul>
    <li>Open Vector &gt; Research Tools &gt; Select by Location.</li>
    <li>Apply the result as a new selection, add to, remove from, or select within the current selection.</li>
    <li>Combine with attribute queries: select by attribute first, then narrow the result by location.</li>
</ul>

<h3>Example</h3>

<ul><li>Selecting all schools located within a 5 km radius of a particular village.</li></ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Within needs the whole feature inside; intersect needs only a touch of overlap.</p>
</div>