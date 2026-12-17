<?php
// Topic 14.6: Backend Development
$topic_14_6 = <<<'HTML'
<p>
    The backend is the server-side application: it receives requests, applies the rules and talks to the database.
    Validation, calculations and permission checks live here so all rules are enforced consistently on the server.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Organise server code into routes, business rules and data access</li>
    <li>Protect queries using prepared statements</li>
    <li>Log application errors and critical user actions</li>
</ul>

<h3>Visual Guide: Inside the Server Application</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Client</div>
        <div class="gx-body">Web map or mobile app sends request</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Routes</div>
        <div class="gx-body">Receive requests &amp; write logs</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Business Rules</div>
        <div class="gx-body">Validate data &amp; check permissions</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Data Access</div>
        <div class="gx-body">Prepared SQL queries to DB</div>
    </div>
</div>
<div class="gx-caption">
    Client &rarr; Routes &rarr; Rules &rarr; Data Access
</div>

<h3>Technology & Logging</h3>
<ul>
    <li><strong>Data access:</strong> The only part of the server application that talks to the database. Use prepared statements so user input never becomes raw SQL.</li>
    <li><strong>Technology:</strong> Common choices include PHP, Python, Node.js or Java. Write logs for errors and important actions to aid troubleshooting and auditing.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Keep rules in the backend, not only in the browser; users can bypass the browser.</p>
</div>
HTML;

echo $topic_14_6;
?>