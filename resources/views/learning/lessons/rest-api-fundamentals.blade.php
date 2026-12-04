<?php
// Topic 10.8: REST API Fundamentals
$topic_10_8 = <<<'HTML'
<p>A REST API lets the browser work with data through simple web addresses and standard methods.</p>

<h3>Learning goals</h3>
<ul>
    <li>Read REST URLs and methods</li>
    <li>Know common status codes</li>
    <li>Understand CORS</li>
</ul>

<h3>Methods and addresses</h3>
<p>REST uses a URL for each kind of thing and an HTTP method for each action, so the same address can read, create, update or delete.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">api.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.5; color:#f1f5f9;"><code>GET    /api/wards    list
GET    /api/wards/5  one ward
POST   /api/wards    create
PUT    /api/wards/5  update
DELETE /api/wards/5  remove</code></pre>
</div>

<h3>Common status codes</h3>
<p>A status code is a number in every response that tells the browser whether the request worked, so it should be checked first.</p>

<div style="border-radius:8px; overflow:hidden; margin:15px 0; border:1px solid #ddd;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#4a4a4a; color:white;">
            <th style="padding:12px 15px; text-align:left; width:20%;">Code</th>
            <th style="padding:12px 15px; text-align:left;">Meaning</th>
        </tr>
        <tr style="border-bottom:1px solid #ddd;"><td style="padding:12px 15px; background:#f5f7f9; font-weight:bold;">200</td><td style="padding:12px 15px; background:#f5f7f9;">OK</td></tr>
        <tr><td style="padding:12px 15px; background:#ffffff; font-weight:bold;">201</td><td style="padding:12px 15px; background:#ffffff;">Created</td></tr>
        <tr style="border-top:1px solid #ddd;"><td style="padding:12px 15px; background:#f5f7f9; font-weight:bold;">400</td><td style="padding:12px 15px; background:#f5f7f9;">Bad request</td></tr>
        <tr><td style="padding:12px 15px; background:#ffffff; font-weight:bold;">401</td><td style="padding:12px 15px; background:#ffffff;">Not logged in</td></tr>
        <tr style="border-top:1px solid #ddd;"><td style="padding:12px 15px; background:#f5f7f9; font-weight:bold;">404</td><td style="padding:12px 15px; background:#f5f7f9;">Not found</td></tr>
        <tr><td style="padding:12px 15px; background:#ffffff; font-weight:bold;">500</td><td style="padding:12px 15px; background:#ffffff;">Server error</td></tr>
    </table>
</div>

<h3>Formats and limits</h3>
<p>APIs mostly exchange JSON, and a browser rule called CORS decides whether a page may call a server on another domain.</p>
<ul>
    <li>Query parameters such as <code>?type=Urban</code> filter the data; GeoJSON carries the features.</li>
    <li>CORS blocks calls to another domain unless the server allows it.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Design clear URLs first: nouns for data, methods for actions.</p>
</div>
HTML;
echo $topic_10_8;
?>