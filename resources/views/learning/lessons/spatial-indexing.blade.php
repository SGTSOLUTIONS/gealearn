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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">No index</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Scans every row: slow.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">GiST index</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Fast bounding-box search.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">Query planner</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Uses index when possible.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">Faster result</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Same rows, much less time.</div>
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