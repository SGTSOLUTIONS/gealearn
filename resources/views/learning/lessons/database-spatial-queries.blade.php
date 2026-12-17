<?php
// Topic 9.23: Spatial Queries
$topic_9_23 = <<<'HTML'
<p>Spatial queries use spatial functions in WHERE, SELECT or JOIN to answer location questions: Which schools are inside a ward? Which roads cross a flood zone? How far is each point from a station?</p>

<h3>Learning goals</h3>
<ul>
    <li>Write spatial filter queries</li>
    <li>Use ST_Within, ST_Intersects and ST_DWithin</li>
    <li>Combine spatial and attribute filters</li>
    <li>Return readable geometry</li>
</ul>

<h3>Visual Guide: Common spatial questions</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Inside</div>
        <div class="gx-body">Schools within a ward.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Intersects</div>
        <div class="gx-body">Roads crossing a flood zone.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Within distance</div>
        <div class="gx-body">Points within 1 km of a station.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Nearest</div>
        <div class="gx-body">Closest school to each ward centre.</div>
    </div>
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- spatial_queries.sql</div>
    <div><span style="color:#569cd6;">SELECT</span> s.name, w.name</div>
    <div><span style="color:#569cd6;">FROM</span> schools s</div>
    <div><span style="color:#569cd6;">JOIN</span> wards w <span style="color:#569cd6;">ON</span> <span style="color:#dcdcaa;">ST_Within</span>(s.geom, w.geom);</div>
    <div style="margin-top:6px;"><span style="color:#569cd6;">SELECT</span> name</div>
    <div><span style="color:#569cd6;">FROM</span> stations</div>
    <div><span style="color:#569cd6;">WHERE</span> <span style="color:#dcdcaa;">ST_DWithin</span>(geog,</div>
    <div>&nbsp;&nbsp;<span style="color:#dcdcaa;">ST_GeogFromText</span>('POINT(0 0)'), 1000);</div>
</div>

<h3>Patterns</h3>
<ul>
    <li>Use <code>ST_Within(child.geom, parent.geom)</code> for "inside" questions.</li>
    <li>Use <code>ST_DWithin(geog, geog, metres)</code> for radius searches.</li>
    <li>Combine spatial and attribute filters with AND to reduce work.</li>
    <li>Return <code>ST_AsText(geom)</code> or <code>ST_AsGeoJSON(geom)</code> for readable output.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> For radius searches in metres, use geography or a projected geometry with metre units.</p>
</div>
HTML;
echo $topic_9_23;
?>