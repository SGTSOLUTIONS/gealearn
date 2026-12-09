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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #1565C0; color: #fff; padding: 6px; font-weight: bold;">Users</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Individual accounts</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Roles</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Groups of permissions</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Rules</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Workspace / layer</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Services</div>
        <div style="padding: 6px; background: #fff; flex: 1;">WMS / WFS / WCS</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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