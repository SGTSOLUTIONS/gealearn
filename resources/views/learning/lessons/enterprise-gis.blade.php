<?php
// Topic 7.21: Enterprise GIS
$topic_7_21 = <<<'HTML'
<p>
    Enterprise GIS centralizes spatial databases, services, governance, and applications across teams and departments.
    Role-based access, schema standards, backups, and versioning keep multi-user data reliable and secure.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Describe the central geodatabase</li>
    <li>Explain user roles</li>
    <li>Explain versioning</li>
    <li>Name what the system also needs</li>
</ul>
<h3>Visual Guide: Enterprise GIS Roles &amp; Operations</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Central DB</div>
        <div class="gx-body">Single source of truth (PostGIS)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Roles &amp; Edit</div>
        <div class="gx-body">Editors, analysts, field, viewers</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Versioning</div>
        <div class="gx-body">Concurrent edits without clobber</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Ops &amp; Rules</div>
        <div class="gx-body">Backups, naming, metadata, logs</div>
    </div>
</div>

<div style="margin: 15px 0; padding: 10px 14px; background: #f4f7fa; border-left: 4px solid #04AA6D; border-radius: 4px; font-family: monospace; font-size: 13px;">
    Central Geodatabase &rarr; Role Permissions &amp; Versioning &rarr; Live Web Services &rarr; Backups, Standards &amp; Monitoring
</div>

<h3>Users, Roles &amp; Versioning</h3>
<p>
    Enterprise GIS assigns permissions by role—editors write, analysts read and analyze, field staff edit mobile data, and public viewers read.
    Versioning lets multiple editors work concurrently without overwriting each other's changes.
</p>

<h3>Central Geodatabase &amp; System Needs</h3>
<p>
    A central spatial database such as PostGIS serves as the single source of truth and feeds live web services without local copies.
    Complete deployments also require backups, naming and metadata standards, and ongoing monitoring.
</p>



<h3>What the system needs</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Component</th>
            <th style="padding:10px; text-align:left;">Purpose</th>
        </tr>
        <tr><td style="padding:10px;">Central Geodatabase &amp; Roles</td><td style="padding:10px;">Single source of truth with read/write access matched to editors, analysts, field staff, and viewers</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Versioning &amp; Services</td><td style="padding:10px;">Supports parallel editing and live web services without local copies</td></tr>
        <tr><td style="padding:10px;">Governance &amp; Ops</td><td style="padding:10px;">Backups, naming and metadata standards, and monitoring</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Agree naming, metadata, and editing rules before adding users.</p>
</div>
HTML;

echo $topic_7_21;
?>