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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Source Code</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Git repository main branch</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Build</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Compile assets, install dependencies</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Test</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Run automated tests</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Deploy</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Push to production server</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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