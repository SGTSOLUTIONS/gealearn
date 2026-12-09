<?php
// Topic 14.16: Security and Access Control
$topic_14_16 = <<<'HTML'
<p>
    Security and access control protect the GIS system from unauthorized access, data breaches, and malicious attacks.
    Implement multiple layers of defense, including secure connections, input validation, and strict role-based permissions.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Secure database connections and API endpoints</li>
    <li>Protect against SQL injection and XSS</li>
    <li>Audit user activity and system access</li>
</ul>

<h3>Visual Guide: Security Layers</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Network</div>
        <div style="padding: 6px; background: #fff; flex: 1;">HTTPS, SSL/TLS, Firewalls</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Application</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Input validation, prepared statements</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Database</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Least privilege access, encryption</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Auditing</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Monitor logs, track user actions</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Network &rarr; App &rarr; DB &rarr; Audit
</div>

<h3>Best Practices</h3>
<ul>
    <li><strong>Application Security:</strong> Never trust user input. Always use parameterized queries to prevent SQL injection, especially in spatial functions.</li>
    <li><strong>Database Security:</strong> Use dedicated database roles for the web app that only have the necessary permissions (e.g., SELECT, INSERT).</li>
    <li><strong>Auditing:</strong> Keep logs of who accessed what data and when, especially for sensitive property or personal information.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Keep your software dependencies (libraries, frameworks) up to date to patch known vulnerabilities.</p>
</div>
HTML;

echo $topic_14_16;
?>