<?php
// Topic 10.2: Client-Server Architecture
$topic_10_2 = <<<'HTML'
<p>The client (browser) asks for data; the server finds it and sends the answer back. Every web map is a conversation between these two sides.</p>

<h3>Learning goals</h3>
<ul>
    <li>Define client and server</li>
    <li>Describe request and response</li>
    <li>Explain the three tiers</li>
</ul>



<h3>Three tiers of a Web GIS</h3>
<p>A tier is one layer of the system. The request goes down from the browser to the database, and the response comes back up.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Client (browser)</div>
        <div style="padding:15px; text-align:center;">
            <p>HTML, CSS, JavaScript.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Web server</div>
        <div style="padding:15px; text-align:center;">
            <p>Apache or Nginx, PHP.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Spatial database</div>
        <div style="padding:15px; text-align:center;">
            <p>PostGIS.</p>
        </div>
    </div>
</div>

<h3>The browser asks, the server answers</h3>
<p>Client-side code sends a request to a server address and receives data back; fetch() is the standard way to do this in JavaScript.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">client.js</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.5; color:#f1f5f9;"><code>// the browser asks, the server answers
fetch('/api/wards.php')
  .then(r =&gt; r.json())
  .then(data =&gt; console.log(data));</code></pre>
</div>
<h3>Requests and responses</h3>
<p>Every exchange is a request from the client and a response from the server that carries data plus a status code such as 200.</p>

<div style="border-radius:8px; overflow:hidden; margin:15px 0; border:1px solid #ddd;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#4a4a4a; color:white;">
            <th style="padding:12px 15px; text-align:left;">Term</th>
            <th style="padding:12px 15px; text-align:left;">Meaning</th>
        </tr>
        <tr style="border-bottom:1px solid #ddd;">
            <td style="padding:12px 15px; background:#f5f7f9; font-weight:bold; width:30%;">Request</td>
            <td style="padding:12px 15px; background:#f5f7f9;">A message from the client, such as GET /api/wards</td>
        </tr>
        <tr>
            <td style="padding:12px 15px; background:#ffffff; font-weight:bold;">Response</td>
            <td style="padding:12px 15px; background:#ffffff;">The server's answer: data plus a status code</td>
        </tr>
        <tr style="border-top:1px solid #ddd;">
            <td style="padding:12px 15px; background:#f5f7f9; font-weight:bold;">Map server</td>
            <td style="padding:12px 15px; background:#f5f7f9;">Software such as GeoServer that publishes map images and features (Module 11)</td>
        </tr>
    </table>
</div>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Never put database passwords in browser code; keep them on the server.</p>
</div>
HTML;
echo $topic_10_2;
?>