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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Requirements</div>
        <div style="padding: 6px; background: #fff; flex: 1;">What must the system answer?</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Entities and columns</div>
        <div style="padding: 6px; background: #fff; flex: 1;">wards, schools, roads</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Relationships</div>
        <div style="padding: 6px; background: #fff; flex: 1;">keys that link the tables</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Create and test</div>
        <div style="padding: 6px; background: #fff; flex: 1;">load sample data</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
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