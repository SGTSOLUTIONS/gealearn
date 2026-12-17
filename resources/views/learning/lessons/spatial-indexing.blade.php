<?php
// Topic 9.22: Spatial Indexing
$topic_9_22 = <<<'HTML'
<p>A spatial index speeds up queries that filter by location. PostGIS uses GiST indexes on geometry columns; without one, every spatial query scans the whole table. Create an index with CREATE INDEX ... USING GIST (geom).</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain why spatial indexes matter</li>
    <li>Create a GiST index</li>
    <li>Check that a query uses it</li>
    <li>Know index trade-offs</li>
</ul>

<h3>Visual Guide: Index speeds up spatial filtering</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">No index</div>
        <div class="gx-body">Scans every row: slow.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">GiST index</div>
        <div class="gx-body">Fast bounding-box search.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Query planner</div>
        <div class="gx-body">Uses index when possible.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Faster result</div>
        <div class="gx-body">Same rows, much less time.</div>
    </div>
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- spatial_index.sql</div>
    <div><span style="color:#569cd6;">CREATE INDEX</span> wards_geom_idx</div>
    <div><span style="color:#569cd6;">ON</span> wards <span style="color:#569cd6;">USING GIST</span> (geom);</div>
    <div style="margin-top:6px;"><span style="color:#569cd6;">EXPLAIN ANALYZE</span></div>
    <div><span style="color:#569cd6;">SELECT</span> * <span style="color:#569cd6;">FROM</span> wards</div>
    <div><span style="color:#569cd6;">WHERE</span> <span style="color:#dcdcaa;">ST_Intersects</span>(geom, <span style="color:#dcdcaa;">ST_MakePoint</span>(0, 0));</div>
</div>

<h3>Index notes</h3>
<ul>
    <li>Use GiST for geometry; BRIN is useful for very large, sorted datasets.</li>
    <li>Indexes speed up reads but slow down inserts and updates; create only the ones you need.</li>
    <li>Use <code>EXPLAIN ANALYZE</code> to confirm the index is used.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Create a spatial index on every geometry column used in WHERE or JOIN conditions.</p>
</div>
HTML;
echo $topic_9_22;
?>