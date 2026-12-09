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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #1565C0; color: #fff; padding: 6px; font-weight: bold;">1 Reproduce</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Same request, same error</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Check Preview</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Layer Preview works?</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Read Logs</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Find the exception</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Fix &amp; Test</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Apply and re-check</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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