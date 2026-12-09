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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Architecture</div>
        <div style="padding: 6px; background: #fff; flex: 1;">System diagrams, data flow</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Data Dictionary</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Table schemas, field meanings</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 API Reference</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Endpoints, parameters, examples</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 User Manual</div>
        <div style="padding: 6px; background: #fff; flex: 1;">How to use the map and tools</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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