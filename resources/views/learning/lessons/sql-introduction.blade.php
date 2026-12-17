<?php
// Topic 9.3: SQL Introduction
$topic_9_3 = <<<'HTML'
<p>SQL is the standard language to create, read, change and delete data in a database. It is divided into DDL for defining structure and DML for working with data, keeping queries readable and maintainable.</p>

<h3>Learning goals</h3>
<ul>
    <li>Use the four main data commands</li>
    <li>Tell DDL from DML</li>
    <li>Write neat statements</li>
</ul>

<h3>Visual Guide: CRUD — the four everyday jobs</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Create</div>
        <div class="gx-body">INSERT</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Read</div>
        <div class="gx-body">SELECT</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Update</div>
        <div class="gx-body">UPDATE</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Delete</div>
        <div class="gx-body">DELETE</div>
    </div>
</div>

<div class="gx-caption">
    &larr; CREATE / ALTER / DROP define the structure &rarr;
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- sql_intro.sql</div>
    <div><span style="color:#569cd6;">SELECT</span> * <span style="color:#569cd6;">FROM</span> wards;</div>
    <div><span style="color:#569cd6;">INSERT INTO</span> wards (name) <span style="color:#569cd6;">VALUES</span> (<span style="color:#ce9178;">'D'</span>);</div>
    <div><span style="color:#569cd6;">UPDATE</span> wards <span style="color:#569cd6;">SET</span> pop = <span style="color:#b5cea8;">6000</span> <span style="color:#569cd6;">WHERE</span> name = <span style="color:#ce9178;">'D'</span>;</div>
    <div><span style="color:#569cd6;">DELETE FROM</span> wards <span style="color:#569cd6;">WHERE</span> name = <span style="color:#ce9178;">'D'</span>;</div>
</div>

<h3>DDL and DML</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Group</th>
            <th style="padding:10px; text-align:left;">Commands</th>
            <th style="padding:10px; text-align:left;">Works on</th>
        </tr>
        <tr><td style="padding:10px;">DDL</td><td style="padding:10px;">CREATE, ALTER, DROP</td><td style="padding:10px;">Structure</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">DML</td><td style="padding:10px;">INSERT, SELECT, UPDATE, DELETE</td><td style="padding:10px;">Rows</td></tr>
    </table>
</div>

<h3>Writing rules</h3>
<ul>
    <li>End each statement with a semicolon (<code>;</code>).</li>
    <li>Keywords are not case sensitive; text values can be, and PostgreSQL folds unquoted names to lower case.</li>
    <li>Comments: <code>--</code> for one line, <code>/* ... */</code> for many lines.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Write keywords in capitals and one clause per line to keep queries readable.</p>
</div>
HTML;
echo $topic_9_3;
?>