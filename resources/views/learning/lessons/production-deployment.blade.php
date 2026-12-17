<?php
// Topic 14.18: Production Deployment
$topic_14_18 = <<<'HTML'
<p>
    Production deployment is the process of moving the GIS application from a development environment to a live server.
    A successful deployment involves configuring the server, securing the environment, and ensuring a smooth transition for users.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Set up production servers (cloud or on-premise)</li>
    <li>Configure environment variables and secrets</li>
    <li>Automate deployment and rollback strategies</li>
</ul>

<h3>Visual Guide: Deployment Pipeline</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Source Code</div>
        <div class="gx-body">Git repository main branch</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Build</div>
        <div class="gx-body">Compile assets, install dependencies</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Test</div>
        <div class="gx-body">Run automated tests</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Deploy</div>
        <div class="gx-body">Push to production server</div>
    </div>
</div>
<div class="gx-caption">
    Source &rarr; Build &rarr; Test &rarr; Deploy
</div>

<h3>Deployment Checklist</h3>
<ul>
    <li><strong>Environment configuration:</strong> Store database credentials, API keys, and tokens in environment variables (e.g., <code>.env</code> files), never in the source code.</li>
    <li><strong>Server setup:</strong> Use a production-grade web server (Nginx, Apache) and WSGI/ASGI server (Gunicorn) if using Python. Enable HTTPS.</li>
    <li><strong>Database migrations:</strong> Run database schema updates carefully using migration scripts to avoid data loss.</li>
    <li><strong>Backup & Rollback:</strong> Always backup the database before deploying. Have a plan to roll back to the previous version if something fails.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Deploy to a staging environment first that mirrors production exactly, to catch bugs safely.</p>
</div>
HTML;

echo $topic_14_18;
?>