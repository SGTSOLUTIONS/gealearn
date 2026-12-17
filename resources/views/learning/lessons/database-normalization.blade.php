<?php
// Topic 9.14: Database Normalization
$topic_9_14 = <<<'HTML'
<p>Normalization organises tables so that each fact is stored only once. This reduces data duplication, prevents update errors, and keeps the database smaller and more consistent.</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain normalization</li>
    <li>Recognise 1NF, 2NF and 3NF</li>
    <li>Split a wide table</li>
    <li>Know when to denormalise</li>
</ul>

<h3>Visual Guide: The normal forms</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1NF</div>
        <div class="gx-body">One value per cell and no repeating groups.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2NF</div>
        <div class="gx-body">Every column depends on the whole primary key.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3NF</div>
        <div class="gx-body">Columns depend only on the key, not on other non-key columns.</div>
    </div>
</div>

<div class="gx-caption">
    &larr; each fact stored once &rarr;
</div>

<h3>Before: ward data repeats in every row</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">school</th>
            <th style="padding:10px; text-align:left;">ward</th>
            <th style="padding:10px; text-align:left;">ward_pop</th>
        </tr>
        <tr><td style="padding:10px;">School 1</td><td style="padding:10px;">Ward A</td><td style="padding:10px;">5400</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">School 2</td><td style="padding:10px;">Ward A</td><td style="padding:10px;">5400</td></tr>
        <tr><td style="padding:10px;">School 3</td><td style="padding:10px;">Ward B</td><td style="padding:10px;">4100</td></tr>
    </table>
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- normalize.txt</div>
    <div>before: schools(name, ward, ward_pop)</div>
    <div>after: wards(ward_id, name, pop)</div>
    <div>schools(school_id, name, ward_id)</div>
</div>

<h3>Good to know</h3>
<ul>
    <li>Normalizing means less duplication, fewer update errors and a smaller database.</li>
    <li>Mostly normalise; denormalise on purpose for speed, for example in reporting tables.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Aim for third normal form, then denormalise only where speed needs it.</p>
</div>
HTML;
echo $topic_9_14;
?>