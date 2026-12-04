<?php
// Topic 10.23: Web GIS Deployment
$topic_10_23 = <<<'HTML'
<p>Deployment moves a Web GIS from your computer to a live server, where real users can reach it safely and quickly.</p>

<h3>Learning goals</h3>
<ul>
    <li>Prepare a server</li>
    <li>Move files and database</li>
    <li>Go live safely</li>
</ul>

<h3>A deployment checklist</h3>
<p>Deployment is a short list of steps that must be done in order, so that the live site is complete, secure and reachable.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">deploy.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Copy files to the server
2. Import the database
3. Set secrets in the environment
4. Enable HTTPS
5. Test the live map</code></pre>
</div>

<h3>Deployment pieces</h3>
<p>A live Web GIS depends on several pieces that all have to be in place before the first visit goes through.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Files</div>
        <div style="padding:15px; text-align:center;">
            <p>HTML, CSS, JS and PHP.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Database</div>
        <div style="padding:15px; text-align:center;">
            <p>PostGIS and its data.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Configuration</div>
        <div style="padding:15px; text-align:center;">
            <p>Secrets and URLs.</p>
        </div>
    </div>
</div>

<h3>Before you go live</h3>
<ul>
    <li>Keep secrets in environment variables; never commit them to the repository.</li>
    <li>Enable HTTPS and check every API URL and map tile URL.</li>
    <li>Make a backup of the database before you import or upgrade it.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Deploy to a test server first, and keep a copy of the working version ready to restore.</p>
</div>
HTML;
echo $topic_10_23;
?>