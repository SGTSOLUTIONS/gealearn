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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Network</div>
        <div class="gx-body">HTTPS, SSL/TLS, Firewalls</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Application</div>
        <div class="gx-body">Input validation, prepared statements</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Database</div>
        <div class="gx-body">Least privilege access, encryption</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Auditing</div>
        <div class="gx-body">Monitor logs, track user actions</div>
    </div>
</div>
<div class="gx-caption">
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