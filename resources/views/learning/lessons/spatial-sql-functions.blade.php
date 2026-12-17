<?php
// Topic 9.21: Spatial SQL Functions
$topic_9_21 = <<<'HTML'
<p>Spatial SQL functions operate on geometries and return numbers, booleans, geometries or text. They include measurement functions (ST_Area, ST_Length), relationship tests (ST_Intersects, ST_Within), constructors (ST_MakePoint) and output functions (ST_AsText).</p>

<h3>Learning goals</h3>
<ul>
    <li>Use measurement functions</li>
    <li>Use relationship tests</li>
    <li>Create and convert geometries</li>
    <li>Read function names</li>
</ul>

<h3>Visual Guide: Function families</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Measure</div>
        <div class="gx-body">ST_Area, ST_Length, ST_Distance.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Relationship</div>
        <div class="gx-body">ST_Intersects, ST_Within, ST_Contains.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Constructor</div>
        <div class="gx-body">ST_MakePoint, ST_GeomFromText.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Output</div>
        <div class="gx-body">ST_AsText, ST_AsGeoJSON.</div>
    </div>
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- spatial_functions.sql</div>
    <div><span style="color:#569cd6;">SELECT</span> name, <span style="color:#dcdcaa;">ST_Area</span>(geom) <span style="color:#569cd6;">AS</span> area</div>
    <div><span style="color:#569cd6;">FROM</span> wards</div>
    <div><span style="color:#569cd6;">ORDER BY</span> area <span style="color:#569cd6;">DESC</span>;</div>
    <div style="margin-top:6px;"><span style="color:#569cd6;">SELECT</span> w.name, s.name</div>
    <div><span style="color:#569cd6;">FROM</span> wards w</div>
    <div><span style="color:#569cd6;">JOIN</span> schools s <span style="color:#569cd6;">ON</span> <span style="color:#dcdcaa;">ST_Within</span>(s.geom, w.geom);</div>
</div>

<h3>Function families</h3>
<table style="border-collapse: collapse; width: 100%; font-size: 12px; margin: 15px 0;">
    <tr style="background:#282A35; color:#fff;"><th style="padding:6px; border:1px solid #ddd; text-align:left;">Family</th><th style="padding:6px; border:1px solid #ddd; text-align:left;">Examples</th></tr>
    <tr><td style="padding:6px; border:1px solid #ddd;">Measurement</td><td style="padding:6px; border:1px solid #ddd;"><code>ST_Area</code>, <code>ST_Length</code>, <code>ST_Perimeter</code>, <code>ST_Distance</code></td></tr>
    <tr><td style="padding:6px; border:1px solid #ddd;">Relationship</td><td style="padding:6px; border:1px solid #ddd;"><code>ST_Intersects</code>, <code>ST_Within</code>, <code>ST_Contains</code>, <code>ST_Touches</code></td></tr>
    <tr><td style="padding:6px; border:1px solid #ddd;">Constructors</td><td style="padding:6px; border:1px solid #ddd;"><code>ST_MakePoint</code>, <code>ST_GeomFromText</code>, <code>ST_SetSRID</code></td></tr>
    <tr><td style="padding:6px; border:1px solid #ddd;">Output</td><td style="padding:6px; border:1px solid #ddd;"><code>ST_AsText</code>, <code>ST_AsGeoJSON</code>, <code>ST_AsBinary</code></td></tr>
</table>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Check whether a measurement function returns units in the SRID’s units; for 4326 the result is in degrees, not metres.</p>
</div>
HTML;
echo $topic_9_21;
?>