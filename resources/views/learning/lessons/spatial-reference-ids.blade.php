<?php
// Topic 9.20: Spatial Reference IDs
$topic_9_20 = <<<'HTML'
<p>Every spatial column uses a Spatial Reference ID (SRID) that identifies its coordinate reference system (CRS). Geometry and geography columns must use a known SRID, and you should transform data to a common SRID before comparing geometries.</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain what an SRID is</li>
    <li>Read common SRIDs (4326, 3857, UTM)</li>
    <li>Set and change an SRID</li>
    <li>Avoid SRID mismatch errors</li>
</ul>

<h3>Visual Guide: Common SRIDs</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">4326</div>
        <div style="padding: 6px; background: #fff; flex: 1;">WGS 84 longitude/latitude.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">3857</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Web Mercator (web maps).</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">32633</div>
        <div style="padding: 6px; background: #fff; flex: 1;">UTM zone 33N, metres.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">SRID mismatch</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Operation on mixed SRIDs fails.</div>
    </div>
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- srid.sql</div>
    <div><span style="color:#569cd6;">SELECT</span> <span style="color:#dcdcaa;">ST_SRID</span>(geom) <span style="color:#569cd6;">FROM</span> wards <span style="color:#569cd6;">LIMIT</span> 1;</div>
    <div><span style="color:#569cd6;">SELECT</span> <span style="color:#dcdcaa;">ST_Transform</span>(geom, 3857) <span style="color:#569cd6;">FROM</span> wards;</div>
</div>

<h3>SRID rules</h3>
<ul>
    <li>Always declare the SRID in the geometry column, e.g. <code>GEOMETRY(Polygon, 4326)</code>.</li>
    <li>Use <code>ST_Transform(geom, target_srid)</code> to reproject.</li>
    <li>Check mismatches with <code>ST_SRID</code>; mixed SRIDs cause errors or wrong results.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Store data in one SRID (often 4326 or a local UTM) and transform only for analysis or display.</p>
</div>
HTML;
echo $topic_9_20;
?>