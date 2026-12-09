<?php
// Topic 15.10: PostgreSQL Reference
$topic_15_10 = <<<'HTML'
<p>
    PostgreSQL is the open-source database that hosts PostGIS, with the psql shell and backup tools used most often.
    The default port is 5432, and pgAdmin gives a graphical way to manage databases.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Open the psql shell</li>
    <li>List databases and tables</li>
    <li>Back up and restore</li>
</ul>

<h3>Visual Guide: Backing Up a Database</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Open psql &amp; connect to DB</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">List tables to confirm DB</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Run pg_dump for backup file</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Store file away from server</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    psql &rarr; List &rarr; Dump &rarr; Store &rarr; Restore
</div>

<h3>Common psql commands</h3>
<ul>
    <li><code>\l</code> lists databases.</li>
    <li><code>\dt</code> lists tables.</li>
    <li><code>\d</code> tablename shows the columns and indexes of a table.</li>
    <li><code>\i</code> script.sql runs an SQL script file.</li>
</ul>

<h3>Ports & Access & Backup</h3>
<ul>
    <li><strong>Ports & tuning:</strong> The default port is 5432, and pgAdmin gives a graphical way to manage databases. Run <code>VACUUM ANALYZE</code> regularly, and use <code>EXPLAIN ANALYZE</code> to inspect how a query executes.</li>
    <li><strong>Roles and permissions:</strong> Create separate roles for admins, the app and read-only users. Use <code>GRANT</code> and <code>REVOKE</code> to control who can read or write tables.</li>
    <li><strong>Configuration files:</strong> The <code>postgresql.conf</code> file holds general settings. The <code>pg_hba.conf</code> file decides who may connect.</li>
    <li><strong>Backup and restore:</strong> <code>pg_dump</code> saves a database to a file and <code>pg_restore</code> brings it back. Practise the restore before you need it.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Schedule pg_dump backups automatically and test a restore at least once.</p>
</div>
HTML;

echo $topic_15_10;
?>