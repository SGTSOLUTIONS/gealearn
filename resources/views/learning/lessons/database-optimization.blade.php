<?php
// Topic 9.26: Database Optimization
$topic_9_26 = <<<'HTML'
<p>Optimization makes queries and the database run faster. Main levers: good schema design, proper indexes, efficient SQL, fresh statistics and appropriate hardware settings.</p>

<h3>Learning goals</h3>
<ul>
    <li>Read EXPLAIN plans</li>
    <li>Improve slow queries</li>
    <li>Use indexes wisely</li>
    <li>Keep statistics fresh</li>
</ul>

<h3>Visual Guide: Optimization checklist</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Explain</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Find the slow step.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">Index</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Add for filtered/joined columns.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">Rewrite</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Avoid SELECT *, use LIMIT, pre-filter.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">Analyze</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Refresh statistics.</div>
    </div>
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- optimize.sql</div>
    <div><span style="color:#569cd6;">EXPLAIN ANALYZE</span></div>
    <div><span style="color:#569cd6;">SELECT</span> name, pop</div>
    <div><span style="color:#569cd6;">FROM</span> wards</div>
    <div><span style="color:#569cd6;">WHERE</span> pop &gt; 5000</div>
    <div><span style="color:#569cd6;">ORDER BY</span> pop <span style="color:#569cd6;">DESC</span>;</div>
</div>

<h3>Optimization notes</h3>
<ul>
    <li>Read <code>EXPLAIN ANALYZE</code> output to see if an index is used or a sequential scan happens.</li>
    <li>Select only needed columns; geometry columns are large.</li>
    <li>Filter with <code>WHERE</code> before joining or aggregating when possible.</li>
    <li>Keep statistics fresh with <code>ANALYZE</code>; the planner depends on them.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Optimize queries, not just indexes; a small SQL rewrite often beats adding another index.</p>
</div>
HTML;
echo $topic_9_26;
?>