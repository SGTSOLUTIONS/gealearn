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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Client</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Web map or mobile app sends request</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Routes</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Receive requests &amp; write logs</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Business Rules</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Validate data &amp; check permissions</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Data Access</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Prepared SQL queries to DB</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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