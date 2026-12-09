<?php
// Topic 14.15: Testing and Debugging
$topic_14_15 = <<<'HTML'
<p>
    Testing and debugging ensures the GIS application works as intended across different browsers, datasets and user roles.
    Test the system systematically, from database queries to frontend rendering, and log errors for fast resolution.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Perform unit, integration, and UI testing</li>
    <li>Debug spatial queries and map rendering</li>
    <li>Handle edge cases like missing data or invalid geometries</li>
</ul>

<h3>Visual Guide: Testing Workflow</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Unit Tests</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Test API endpoints &amp; DB queries</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Integration</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Frontend to backend to DB</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 UI/UX</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Map interactions on multiple devices</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Fix &amp; Log</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Resolve bugs &amp; update error logs</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Unit &rarr; Integration &rarr; UI &rarr; Fix
</div>

<h3>Testing Areas</h3>
<ul>
    <li><strong>Data validation:</strong> Test how the system handles null geometries, incorrect SRIDs, and massive datasets.</li>
    <li><strong>API & UI:</strong> Check status codes (404, 500) and ensure the map UI gives clear feedback when a layer fails to load.</li>
    <li><strong>Debugging:</strong> Use browser dev tools for frontend issues (CORS, JS errors) and server logs for backend SQL errors.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Create a "dummy" dataset with intentional errors to test your validation logic.</p>
</div>
HTML;

echo $topic_14_15;
?>