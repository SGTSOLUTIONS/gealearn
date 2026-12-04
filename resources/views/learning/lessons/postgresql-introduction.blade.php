<?php
// Topic 9.16: PostgreSQL Introduction
$topic_9_16 = <<<'HTML'
<p>PostgreSQL is a powerful open-source relational database. It is ACID-compliant, highly extensible and the foundation for PostGIS, the leading spatial database extension.</p>

<h3>Learning goals</h3>
<ul>
    <li>Know PostgreSQL's main features</li>
    <li>Understand schemas and roles</li>
    <li>Connect to a PostgreSQL database</li>
    <li>See why it is used for GIS</li>
</ul>

<h3>Visual Guide: PostgreSQL architecture</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Client</div>
        <div style="padding: 6px; background: #fff; flex: 1;">psql, pgAdmin, QGIS.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">Server</div>
        <div style="padding: 6px; background: #fff; flex: 1;">PostgreSQL process, port 5432.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">Database</div>
        <div style="padding: 6px; background: #fff; flex: 1;">gisdb (tables, schemas).</div>
    </div>
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- postgres_intro.sql</div>
    <div><span style="color:#569cd6;">SELECT</span> version();</div>
    <div><span style="color:#569cd6;">CREATE ROLE</span> gis_user <span style="color:#569cd6;">WITH LOGIN PASSWORD</span> 'secret';</div>
    <div><span style="color:#569cd6;">CREATE DATABASE</span> gisdb <span style="color:#569cd6;">OWNER</span> gis_user;</div>
</div>

<h3>Key features</h3>
<ul>
    <li>ACID compliance and strong data integrity.</li>
    <li>Extensible: custom types, functions and extensions such as PostGIS.</li>
    <li>Schemas, roles and permissions for multi-user projects.</li>
    <li>Excellent support for large datasets and complex queries.</li>
</ul>
<h3>Why PostgreSQL for GIS</h3>
<ul>
    <li>The PostGIS extension adds full spatial support; extensions are installed with CREATE EXTENSION.</li>
    <li>Tools: psql (command line), pgAdmin, DBeaver and the QGIS DB Manager.</li>
    <li>From Python use psycopg2 or SQLAlchemy; GeoPandas has read_postgis().</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Learn the psql meta-commands (<code>\l</code>, <code>\c</code>, <code>\d</code>); they make database navigation much faster.</p>
</div>
HTML;
echo $topic_9_16;
?>