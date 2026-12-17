<?php
// Topic 9.4: Database Design
$topic_9_4 = <<<'HTML'
<p>Design means deciding the tables, columns and links before you create anything so the structure matches requirements. Good design prevents duplication, keeps data consistent, and saves costly changes later.</p>

<h3>Learning goals</h3>
<ul>
    <li>Plan before building</li>
    <li>Find entities and columns</li>
    <li>Link tables with keys</li>
    <li>Name things clearly</li>
</ul>

<h3>Visual Guide: From idea to tables</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Requirements</div>
        <div class="gx-body">What must the system answer?</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Entities and columns</div>
        <div class="gx-body">wards, schools, roads</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Relationships</div>
        <div class="gx-body">keys that link the tables</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Create and test</div>
        <div class="gx-body">load sample data</div>
    </div>
</div>

<div class="gx-caption">
    &larr; design first, build second &rarr;
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- design.txt</div>
    <div><span style="color:#569cd6;">Entity</span>   <span style="color:#569cd6;">Columns</span></div>
    <div>wards    ward_id, name, geom</div>
    <div>schools  school_id, name, ward_id, geom</div>
    <div>roads    road_id, name, class, geom</div>
</div>

<h3>Design questions and habits</h3>
<ul>
    <li>An entity is a thing you store; an ER diagram draws entities and the relationships between them.</li>
    <li>GIS also needs the geometry type, the SRID (CRS) and the attributes.</li>
    <li>Names: lower case with underscores, no spaces, consistent. Design before data entry: later changes are costly.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Sketch the tables on paper first; fixing a design later costs much more.</p>
</div>
HTML;
echo $topic_9_4;
?>