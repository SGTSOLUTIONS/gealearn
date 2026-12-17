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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Unit Tests</div>
        <div class="gx-body">Test API endpoints &amp; DB queries</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Integration</div>
        <div class="gx-body">Frontend to backend to DB</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 UI/UX</div>
        <div class="gx-body">Map interactions on multiple devices</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Fix &amp; Log</div>
        <div class="gx-body">Resolve bugs &amp; update error logs</div>
    </div>
</div>
<div class="gx-caption">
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