<?php
// Topic 9.10: SQL Select Data
$topic_9_10 = <<<'HTML'
<p>SELECT reads data from one or more tables and returns the result as rows. You can choose specific columns, sort and limit the results, use aggregate functions to summarise data, and group rows to find patterns.</p>

<h3>Learning goals</h3>
<ul>
    <li>Choose columns</li>
    <li>Sort and limit rows</li>
    <li>Use aggregates and GROUP BY</li>
    <li>Rename columns</li>
</ul>

<h3>Visual Guide: The order the database reads a query</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">FROM</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Which table.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">WHERE</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Which rows.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">GROUP BY</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Which groups.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">SELECT</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Which columns.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">ORDER BY / LIMIT</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Sort and trim.</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; not the order you write it &rarr;
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- select.sql</div>
    <div><span style="color:#569cd6;">SELECT</span> name, pop</div>
    <div><span style="color:#569cd6;">FROM</span> wards</div>
    <div><span style="color:#569cd6;">ORDER BY</span> pop <span style="color:#569cd6;">DESC</span></div>
    <div><span style="color:#569cd6;">LIMIT</span> <span style="color:#b5cea8;">5</span>;</div>
    <div style="margin-top:6px;"><span style="color:#569cd6;">SELECT</span> <span style="color:#dcdcaa;">COUNT</span>(*), <span style="color:#dcdcaa;">AVG</span>(pop)</div>
    <div><span style="color:#569cd6;">FROM</span> wards;</div>
</div>

<h3>Clauses and tools</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Task</th>
            <th style="padding:10px; text-align:left;">SQL</th>
        </tr>
        <tr><td style="padding:10px;">Choose columns</td><td style="padding:10px;"><code>SELECT name, pop</code> (a star means all columns: avoid it on big tables)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Sort and limit</td><td style="padding:10px;"><code>ORDER BY pop DESC</code> and <code>LIMIT 10</code></td></tr>
        <tr><td style="padding:10px;">Aggregate and group</td><td style="padding:10px;">COUNT, SUM, AVG, MIN, MAX with <code>GROUP BY type</code></td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Rename</td><td style="padding:10px;"><code>AS: SELECT pop AS population</code></td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Select only the columns you need; geometry columns are heavy.</p>
</div>
HTML;
echo $topic_9_10;
?>