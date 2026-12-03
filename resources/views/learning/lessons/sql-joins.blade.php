<?php
// Topic 9.12: SQL Joins
$topic_9_12 = <<<'HTML'
<p>A join combines rows from two tables using a shared column. You can use different join types to control which rows are returned, and spatial joins use geometry functions instead of shared IDs.</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain a join</li>
    <li>Name the four join types</li>
    <li>Use aliases</li>
    <li>Avoid duplicate rows</li>
</ul>

<h3>Visual Guide: Join types</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">INNER JOIN</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Only rows that match in both.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">LEFT JOIN</div>
        <div style="padding: 6px; background: #fff; flex: 1;">All left rows, NULL if no match.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">RIGHT JOIN</div>
        <div style="padding: 6px; background: #fff; flex: 1;">All right rows, NULL if no match.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">FULL JOIN</div>
        <div style="padding: 6px; background: #fff; flex: 1;">All rows from both tables.</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; LEFT JOIN is the most useful in GIS &rarr;
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- joins.sql</div>
    <div><span style="color:#569cd6;">SELECT</span> w.name,</div>
    <div>&nbsp;&nbsp;<span style="color:#dcdcaa;">COUNT</span>(s.school_id) <span style="color:#569cd6;">AS</span> n</div>
    <div><span style="color:#569cd6;">FROM</span> wards w</div>
    <div><span style="color:#569cd6;">LEFT JOIN</span> schools s</div>
    <div><span style="color:#569cd6;">ON</span> s.ward_id = w.ward_id</div>
    <div><span style="color:#569cd6;">GROUP BY</span> w.name;</div>
</div>

<h3>Joining in practice</h3>
<ul>
    <li>Aliases such as <code>wards w</code> make queries shorter. LEFT JOIN is the most useful join in GIS.</li>
    <li>A spatial join uses <code>ST_Intersects</code> or <code>ST_Within</code> instead of a shared id.</li>
    <li>Duplicate rows in a one-to-many join: the left row repeats, so aggregate or use DISTINCT.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> LEFT JOIN keeps wards with zero schools; INNER JOIN would drop them.</p>
</div>
HTML;
echo $topic_9_12;
?>