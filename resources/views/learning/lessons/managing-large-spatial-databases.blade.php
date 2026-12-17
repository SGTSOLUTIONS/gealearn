<?php
// Topic 9.25: Managing Large Spatial Databases
$topic_9_25 = <<<'HTML'
<p>Large spatial databases need planning: partition big tables, vacuum regularly, keep statistics fresh and use appropriate storage. These practices keep queries fast as data grows.</p>

<h3>Learning goals</h3>
<ul>
    <li>Partition large tables</li>
    <li>Run VACUUM and ANALYZE</li>
    <li>Manage storage and backups</li>
    <li>Monitor performance</li>
</ul>

<h3>Visual Guide: Managing large databases</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Partition</div>
        <div class="gx-body">Split by region or date.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">VACUUM / ANALYZE</div>
        <div class="gx-body">Reclaim space, refresh statistics.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Indexes</div>
        <div class="gx-body">Spatial + attribute indexes.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Backups</div>
        <div class="gx-body">Regular pg_dump + WAL.</div>
    </div>
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- manage_large.sql</div>
    <div><span style="color:#569cd6;">VACUUM ANALYZE</span> wards;</div>
    <div><span style="color:#569cd6;">CREATE TABLE</span> schools_2026 <span style="color:#569cd6;">PARTITION OF</span> schools</div>
    <div><span style="color:#569cd6;">FOR VALUES FROM</span> ('2026-01-01') <span style="color:#569cd6;">TO</span> ('2027-01-01');</div>
</div>

<h3>Best practices</h3>
<ul>
    <li>Partition very large tables by time or region to keep queries and maintenance manageable.</li>
    <li>Run <code>VACUUM ANALYZE</code> after big loads and deletes.</li>
    <li>Monitor slow queries and add indexes only where needed.</li>
    <li>Test restore procedures; a backup is only useful if it restores.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Load data in batches and wrap large loads in transactions; avoid loading millions of rows in a single uncommitted transaction.</p>
</div>
HTML;
echo $topic_9_25;
?>