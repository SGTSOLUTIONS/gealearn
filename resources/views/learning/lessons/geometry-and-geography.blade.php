<?php
// Topic 9.19: Geometry and Geography
$topic_9_19 = <<<'HTML'
<p>PostGIS has two spatial type families: geometry works on a flat plane with a chosen SRID, and geography works on the curved Earth using longitude/latitude. Geometry is faster; geography gives more accurate distances.</p>

<h3>Learning goals</h3>
<ul>
    <li>Tell geometry from geography</li>
    <li>Choose the right type</li>
    <li>Convert between them</li>
    <li>Understand measurement differences</li>
</ul>

<h3>Visual Guide: Geometry vs Geography</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Geometry</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Flat plane, any SRID. Fast.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">Geography</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Curved Earth, lon/lat (SRID 4326). Accurate distances.</div>
    </div>
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- geom_vs_geog.sql</div>
    <div><span style="color:#569cd6;">SELECT</span> <span style="color:#dcdcaa;">ST_Distance</span>(</div>
    <div>&nbsp;&nbsp;<span style="color:#dcdcaa;">ST_GeomFromText</span>('POINT(0 0)', 4326),</div>
    <div>&nbsp;&nbsp;<span style="color:#dcdcaa;">ST_GeomFromText</span>('POINT(1 1)', 4326)</div>
    <div>);</div>
    <div style="margin-top:6px;"><span style="color:#569cd6;">SELECT</span> <span style="color:#dcdcaa;">ST_Distance</span>(</div>
    <div>&nbsp;&nbsp;<span style="color:#dcdcaa;">ST_GeogFromText</span>('POINT(0 0)'),</div>
    <div>&nbsp;&nbsp;<span style="color:#dcdcaa;">ST_GeogFromText</span>('POINT(1 1)')</div>
    <div>);</div>
</div>

<ul>
    <li>Use geometry when you need speed and a projected CRS (e.g. metres).</li>
    <li>Use geography when you need accurate distances in metres on the Earth’s surface.</li>
    <li>Convert with <code>geom::geography</code> or <code>geography::geometry</code>.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> For city-scale work, project to a local UTM SRID and use geometry; for global distance queries, use geography.</p>
</div>
HTML;
echo $topic_9_19;
?>