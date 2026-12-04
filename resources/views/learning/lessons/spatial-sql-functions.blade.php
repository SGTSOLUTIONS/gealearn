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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Measure</div>
        <div style="padding: 6px; background: #fff; flex: 1;">ST_Area, ST_Length, ST_Distance.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">Relationship</div>
        <div style="padding: 6px; background: #fff; flex: 1;">ST_Intersects, ST_Within, ST_Contains.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">Constructor</div>
        <div style="padding: 6px; background: #fff; flex: 1;">ST_MakePoint, ST_GeomFromText.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">Output</div>
        <div style="padding: 6px; background: #fff; flex: 1;">ST_AsText, ST_AsGeoJSON.</div>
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