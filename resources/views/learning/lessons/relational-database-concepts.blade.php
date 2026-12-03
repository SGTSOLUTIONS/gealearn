<?php
// Topic 9.2: Relational Database Concepts
$topic_9_2 = <<<'HTML'
<p>A relational database stores data in tables that are linked to each other by shared values. Each table holds one type of entity, and relationships are created by matching a primary key to a foreign key.</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain tables and links</li>
    <li>Name the relationship types</li>
    <li>Know what a schema is</li>
    <li>Understand ACID</li>
</ul>

<h3>Visual Guide: Two tables, one link</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">wards</div>
        <div style="padding: 6px; background: #fff; flex: 1;">ward_id · name · pop</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&harr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">schools</div>
        <div style="padding: 6px; background: #fff; flex: 1;">school_id · name · ward_id</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">Link</div>
        <div style="padding: 6px; background: #fff; flex: 1;">schools.ward_id = wards.ward_id</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">One-to-many</div>
        <div style="padding: 6px; background: #fff; flex: 1;">one ward has many schools</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; the shared column joins the tables &rarr;
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- relations.sql</div>
    <div><span style="color:#569cd6;">SELECT</span> s.name, w.name</div>
    <div><span style="color:#569cd6;">FROM</span> schools s</div>
    <div><span style="color:#569cd6;">JOIN</span> wards w</div>
    <div><span style="color:#569cd6;">ON</span> s.ward_id = w.ward_id;</div>
</div>

<h3>ACID: rules for safe changes</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Letter</th>
            <th style="padding:10px; text-align:left;">Simple meaning</th>
        </tr>
        <tr><td style="padding:10px;">Atomic</td><td style="padding:10px;">All steps happen, or none</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Consistent</td><td style="padding:10px;">Database rules stay true</td></tr>
        <tr><td style="padding:10px;">Isolated</td><td style="padding:10px;">Users do not see half-done work</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Durable</td><td style="padding:10px;">Saved changes stay after a crash</td></tr>
    </table>
</div>

<h3>Terms</h3>
<ul>
    <li>A relation is another word for a table; a relationship is a link made with a shared column. Types: one-to-one, one-to-many and many-to-many.</li>
    <li>A schema is the design of tables, columns and types; in PostgreSQL it is also a folder inside a database.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Store each fact once and link to it; do not copy it.</p>
</div>
HTML;
echo $topic_9_2;
?>