<?php
// Topic 9.11: SQL Where Conditions
$topic_9_11 = <<<'HTML'
<p>WHERE keeps only the rows that match your conditions. You can compare values, match text patterns, check ranges, and test for NULL to filter your results precisely.</p>

<h3>Learning goals</h3>
<ul>
    <li>Filter rows</li>
    <li>Compare values</li>
    <li>Match text and ranges</li>
    <li>Test for NULL</li>
</ul>

<h3>Visual Guide: Building blocks of a condition</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Compare</div>
        <div style="padding: 6px; background: #fff; flex: 1;">= &lt;&gt; &gt; &lt; &gt;= &lt;=</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">Logic</div>
        <div style="padding: 6px; background: #fff; flex: 1;">AND OR NOT</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">Match</div>
        <div style="padding: 6px; background: #fff; flex: 1;">LIKE IN BETWEEN</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">Missing</div>
        <div style="padding: 6px; background: #fff; flex: 1;">IS NULL IS NOT NULL</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; combine them with brackets &rarr;
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- where.sql</div>
    <div><span style="color:#569cd6;">SELECT</span> * <span style="color:#569cd6;">FROM</span> wards</div>
    <div><span style="color:#569cd6;">WHERE</span> pop &gt; <span style="color:#b5cea8;">5000</span></div>
    <div><span style="color:#569cd6;">AND</span> name <span style="color:#569cd6;">LIKE</span> <span style="color:#ce9178;">'Ward%'</span></div>
    <div><span style="color:#569cd6;">AND</span> type <span style="color:#569cd6;">IN</span> (<span style="color:#ce9178;">'Urban'</span>, <span style="color:#ce9178;">'Peri'</span>);</div>
</div>

<h3>Common conditions</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Condition</th>
            <th style="padding:10px; text-align:left;">Meaning</th>
        </tr>
        <tr><td style="padding:10px;"><code>pop &lt;&gt; 5000</code></td><td style="padding:10px;">Not equal to 5000</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;"><code>name LIKE 'Ward%'</code></td><td style="padding:10px;">Starts with Ward</td></tr>
        <tr><td style="padding:10px;"><code>type IN ('A', 'B')</code></td><td style="padding:10px;">Is A or B</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;"><code>pop BETWEEN 1000 AND 5000</code></td><td style="padding:10px;">In range, ends included</td></tr>
        <tr><td style="padding:10px;"><code>pop IS NULL</code></td><td style="padding:10px;">Value is missing</td></tr>
    </table>
</div>

<h3>Good to know</h3>
<ul>
    <li>% is any text and _ is one character; ILIKE ignores capital letters in PostgreSQL.</li>
    <li>Never write = NULL: it never matches. Use brackets to make combined conditions clear.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Add brackets when mixing AND with OR; AND is evaluated first.</p>
</div>
HTML;
echo $topic_9_11;
?>