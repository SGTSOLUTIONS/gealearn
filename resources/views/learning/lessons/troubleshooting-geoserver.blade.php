<?php
// Topic 11.18: Troubleshooting GeoServer
$topic_11_18 = <<<'HTML'
<p>
    Troubleshooting GeoServer means using logs, the Layer Preview and GetCapabilities to find why a layer or request fails.
    Most problems come down to the data store, the CRS, the style or the service configuration.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Read the GeoServer logs</li>
    <li>Use Layer Preview to isolate a problem</li>
    <li>Fix common CRS and style errors</li>
</ul>

<h3>Visual Guide: Troubleshooting Flow</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Reproduce</div>
        <div class="gx-body">Same request, same error</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Check Preview</div>
        <div class="gx-body">Layer Preview works?</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Read Logs</div>
        <div class="gx-body">Find the exception</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Fix &amp; Test</div>
        <div class="gx-body">Apply and re-check</div>
    </div>
</div>
<div class="gx-caption">
    Reproduce &rarr; Preview &rarr; Logs &rarr; Fix
</div>

<h3>Common problems</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left; width:35%;">Symptom</th>
            <th style="padding:10px; text-align:left; width:65%;">Likely cause &amp; fix</th>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;">Layer not drawn</td>
            <td style="padding:10px; border:1px solid #ddd;">Data store broken, wrong path or missing file; fix the store and re-check the layer</td>
        </tr>
        <tr style="background:#f9fbfd;">
            <td style="padding:10px; border:1px solid #ddd;">Layer in wrong place</td>
            <td style="padding:10px; border:1px solid #ddd;">Wrong CRS or axis order; use Force declared and fix the native CRS</td>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;">Style error</td>
            <td style="padding:10px; border:1px solid #ddd;">Invalid SLD; the log shows the XML error, fix it and re-validate</td>
        </tr>
        <tr style="background:#f9fbfd;">
            <td style="padding:10px; border:1px solid #ddd;">Slow map</td>
            <td style="padding:10px; border:1px solid #ddd;">No index, no tile cache or over-simplified scale rules</td>
        </tr>
    </table>
</div>

<h3>Where to look</h3>
<ul>
    <li><strong>Logs:</strong> GeoServer > Logs (or logs/geoserver.log); the exception at the end usually names the cause.</li>
    <li><strong>Layer Preview:</strong> if it works there, the store and the style are fine and the problem is in the client request.</li>
    <li><strong>GetCapabilities:</strong> confirm the exact layer name, supported CRS and formats before debugging further.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Change one thing at a time and re-check the Layer Preview after each change.</p>
</div>
HTML;

echo $topic_11_18;
?>