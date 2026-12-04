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
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(140px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#282A35; color:white; padding:10px; font-weight:bold;">Intersects</div>
        <div style="padding:15px; font-size:14px;">Features share a common location</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#04AA6D; color:white; padding:10px; font-weight:bold;">Within</div>
        <div style="padding:15px; font-size:14px;">One feature is inside another</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#2196F3; color:white; padding:10px; font-weight:bold;">Contains</div>
        <div style="padding:15px; font-size:14px;">One feature includes another</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#FF9800; color:white; padding:10px; font-weight:bold;">Touches</div>
        <div style="padding:15px; font-size:14px;">Features meet at their boundaries</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#6c757d; color:white; padding:10px; font-weight:bold;">Overlaps</div>
        <div style="padding:15px; font-size:14px;">Features partially share an area</div>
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