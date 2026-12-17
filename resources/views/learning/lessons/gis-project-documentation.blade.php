<?php
// Topic 14.19: GIS Project Documentation
$topic_14_19 = <<<'HTML'
<p>
    GIS project documentation provides the necessary guides, manuals, and records to understand, maintain, and use the system.
    Good documentation covers the architecture, database schema, API references, and user instructions.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Document system architecture and data models</li>
    <li>Create user manuals and API specifications</li>
    <li>Maintain a change log and operational runbooks</li>
</ul>

<h3>Visual Guide: Documentation Types</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Architecture</div>
        <div class="gx-body">System diagrams, data flow</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Data Dictionary</div>
        <div class="gx-body">Table schemas, field meanings</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 API Reference</div>
        <div class="gx-body">Endpoints, parameters, examples</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 User Manual</div>
        <div class="gx-body">How to use the map and tools</div>
    </div>
</div>
<div class="gx-caption">
    Architecture &rarr; Data &rarr; API &rarr; User Guide
</div>

<h3>Documentation Essentials</h3>
<ul>
    <li><strong>Data Dictionary:</strong> List every table, field name, data type, and description so future developers understand the database.</li>
    <li><strong>API Specs:</strong> Use tools like Swagger/OpenAPI to automatically generate interactive API documentation.</li>
    <li><strong>Operational Runbook:</strong> Document how to start/stop servers, run backups, and troubleshoot common issues.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Treat documentation as part of the codebase. Update it whenever a feature changes.</p>
</div>
HTML;

echo $topic_14_19;
?>