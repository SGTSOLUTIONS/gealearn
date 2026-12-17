<?php
// Topic 10.7: PHP for Web GIS
$topic_10_7 = <<<'HTML'
<p>PHP runs on the server: it reads the database and sends data to the map as JSON.</p>

<h3>Learning goals</h3>
<ul>
    <li>Connect PHP to PostgreSQL</li>
    <li>Return GeoJSON</li>
    <li>Prevent SQL injection</li>
</ul>



<h3>One request through PHP</h3>
<p>The browser never runs PHP: it only sends a request and receives the JSON response that the server script produced.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Request</div>
        <div class="gx-body">
            <p>/wards.php</p>
        </div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">PHP script</div>
        <div class="gx-body">
            <p>Connects to the database.</p>
        </div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">PostGIS query</div>
        <div class="gx-body">
            <p>ST_AsGeoJSON.</p>
        </div>
    </div>
    <div class="gx-card gx-c4">
        <div class="gx-head">JSON response</div>
        <div class="gx-body">
            <p>Sent to the browser.</p>
        </div>
    </div>
</div>
<h3>A script that returns wards as JSON</h3>
<p>This PHP script connects to PostGIS, selects the wards with geometry as GeoJSON and sends the result to the browser.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">wards.php</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.5; color:#f1f5f9;"><code>&lt;?php
$pdo = new PDO('pgsql:dbname=gisdb', $u, $p);
$st = $pdo-&gt;query("SELECT name, ST_AsGeoJSON(geom) AS g FROM wards");
header('Content-Type: application/json');
echo json_encode($st-&gt;fetchAll());</code></pre>
</div>

<h3>Safe and flexible</h3>
<p>Server scripts handle user input, so they must use safe patterns; PHP is only one of several languages that can do this job.</p>
<ul>
    <li>Connect with PDO and use prepared statements with placeholders; never paste user input into SQL.</li>
    <li>PHP is not required: Node.js, Python or Java servers do the same job.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Always use prepared statements when the query uses user input.</p>
</div>
HTML;
echo $topic_10_7;
?>