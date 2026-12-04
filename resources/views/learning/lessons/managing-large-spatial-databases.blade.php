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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Partition</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Split by region or date.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">VACUUM / ANALYZE</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Reclaim space, refresh statistics.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">Indexes</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Spatial + attribute indexes.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">Backups</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Regular pg_dump + WAL.</div>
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