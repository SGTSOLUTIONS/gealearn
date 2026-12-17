<?php
// Topic 7.17: GIS Automation
$topic_7_17 = <<<'HTML'
<p>
    GIS automation turns repetitive manual geoprocessing steps into repeatable, documented, and error-free workflows.
    Clear parameters, early input checks, and run logs keep batch jobs safe and easy to maintain.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the automation options</li>
    <li>Decide what to automate first</li>
    <li>Run a tool in batch</li>
    <li>Follow good practice</li>
</ul>

<h3>Visual Guide: Automating a GIS Workflow</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Do By Hand</div>
        <div class="gx-body">Verify steps manually once first</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Batch / Model</div>
        <div class="gx-body">Batch process, Model Builder or Python</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Protect Raw</div>
        <div class="gx-body">Parameterize &amp; keep originals safe</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Log Errors</div>
        <div class="gx-body">Track failures &amp; repeatable outputs</div>
    </div>
</div>
<div style="margin: 15px 0; padding: 10px 14px; background: #f4f7fa; border-left: 4px solid #04AA6D; border-radius: 4px; font-family: monospace; font-size: 13px;">
    Run Manually Once &rarr; Pick Repetitive Task &rarr; Batch / Model / Python &rarr; Parameterize, Keep Raw Safe &amp; Log Errors
</div>

<h3>Automation Options &amp; Batch Runs</h3>
<p>
    Automate workflows with visual model builders, batch processing on one tool across many inputs, or Python scripts and schedulers.
    In QGIS, right-click a Processing tool and choose Execute as Batch Process to run it over multiple datasets.
</p>

<h3>What to Automate &amp; Good Practice</h3>
<p>
    Start with repetitive tasks like multi-file processing or monthly updates after running the steps by hand once.
    Parameterize inputs, keep original files untouched, and log errors so workflows stay reliable.
</p>



<h3>Automation options at a glance</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Option</th>
            <th style="padding:10px; text-align:left;">How It Works</th>
        </tr>
        <tr><td style="padding:10px;">Model Builder / Batch</td><td style="padding:10px;">Visual workflow diagrams or running one tool across many inputs in batch</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Python / Scheduler</td><td style="padding:10px;">Scripted geoprocessing (such as PyQGIS) and scheduled automated runs</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Automate a task only after you have done it correctly by hand once.</p>
</div>
HTML;

echo $topic_7_17;
?>