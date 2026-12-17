<?php
// Topic 11.14: Securing Map Services
$topic_11_14 = <<<'HTML'
<p>
    Securing map services means controlling who can read and edit data through WMS, WFS, WCS and WMTS.
    GeoServer provides users, groups, roles and per-workspace or per-layer security rules.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Set up users and roles</li>
    <li>Protect a workspace or layer</li>
    <li>Secure the admin interface</li>
</ul>

<h3>Visual Guide: Layered Security</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Users</div>
        <div class="gx-body">Individual accounts</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Roles</div>
        <div class="gx-body">Groups of permissions</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Rules</div>
        <div class="gx-body">Workspace / layer</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Services</div>
        <div class="gx-body">WMS / WFS / WCS</div>
    </div>
</div>
<div class="gx-caption">
    Users &rarr; Roles &rarr; Rules &rarr; Services
</div>

<h3>Ways to secure GeoServer</h3>
<ul>
    <li>Change the default admin password immediately; then create named user accounts and assign roles under Security > Users, Groups, Roles.</li>
    <li>Use Security > Data to set read/write rules per workspace and per layer; use Security > Services to disable services you do not use.</li>
    <li>Put GeoServer behind a reverse proxy with HTTPS and restrict the admin interface to internal IP addresses.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Deny by default, then add explicit read rules where needed, so new layers are never accidentally public.</p>
</div>
HTML;

echo $topic_11_14;
?>