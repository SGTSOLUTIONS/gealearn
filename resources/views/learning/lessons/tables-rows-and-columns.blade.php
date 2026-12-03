<?php
// Topic 9.5: Tables, Rows and Columns
$topic_9_5 = <<<'HTML'
<p>A table holds records as rows, where each row represents one feature, and each column holds one kind of value or property. In a spatial table, one special column called <code>geom</code> holds the shapes (points, lines, or polygons) that make the table mappable.</p>

<h3>Learning goals</h3>
<ul>
    <li>Tell rows from columns</li>
    <li>Choose a data type</li>
    <li>Understand NULL</li>
    <li>Know a spatial table</li>
</ul>

<h3>Visual Guide: Row = one feature, column = one field</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">ward_id</th>
            <th style="padding:10px; text-align:left;">name</th>
            <th style="padding:10px; text-align:left;">pop</th>
            <th style="padding:10px; text-align:left;">geom</th>
        </tr>
        <tr><td style="padding:10px;">1</td><td style="padding:10px;">Ward A</td><td style="padding:10px;">5400</td><td style="padding:10px;">POLYGON (...)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">2</td><td style="padding:10px;">Ward B</td><td style="padding:10px;">4100</td><td style="padding:10px;">POLYGON (...)</td></tr>
        <tr><td style="padding:10px;">3</td><td style="padding:10px;">Ward C</td><td style="padding:10px;">7800</td><td style="padding:10px;">POLYGON (...)</td></tr>
    </table>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; the geom column holds the shapes &rarr;
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- table.sql</div>
    <div style="color:#6a9955; margin-bottom:6px;">-- row = one ward, column = one property</div>
    <div><span style="color:#569cd6;">SELECT</span> name, pop</div>
    <div><span style="color:#569cd6;">FROM</span> wards;</div>
</div>

<h3>Common data types</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Type</th>
            <th style="padding:10px; text-align:left;">Stores</th>
            <th style="padding:10px; text-align:left;">Example</th>
        </tr>
        <tr><td style="padding:10px;">INTEGER</td><td style="padding:10px;">Whole numbers</td><td style="padding:10px;">5400</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">NUMERIC</td><td style="padding:10px;">Decimal numbers</td><td style="padding:10px;">12.75</td></tr>
        <tr><td style="padding:10px;">TEXT / VARCHAR</td><td style="padding:10px;">Words</td><td style="padding:10px;">Ward A</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">DATE / BOOLEAN</td><td style="padding:10px;">Dates / true or false</td><td style="padding:10px;">2026-01-15 / true</td></tr>
    </table>
</div>

<h3>Good to know</h3>
<ul>
    <li><strong>NULL</strong> is a missing or unknown value: it is not zero or empty text.</li>
    <li>A <strong>spatial table</strong> is a table with a geometry column. See a table's structure with <code>\d wards</code> in psql.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Pick the right type: numbers belong in numeric columns, not text.</p>
</div>
HTML;
echo $topic_9_5;
?>