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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Explain</div>
        <div class="gx-body">Find the slow step.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Index</div>
        <div class="gx-body">Add for filtered/joined columns.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Rewrite</div>
        <div class="gx-body">Avoid SELECT *, use LIMIT, pre-filter.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Analyze</div>
        <div class="gx-body">Refresh statistics.</div>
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