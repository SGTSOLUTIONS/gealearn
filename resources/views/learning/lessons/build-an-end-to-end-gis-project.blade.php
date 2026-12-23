<?php
// Topic 16.16: Build an End-to-End GIS Project
$topic_16_16 = <<<'HTML'
<p>An end-to-end project goes from raw data to a published, documented system.</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the six project stages</li>
    <li>Connect the tools you have learned</li>
    <li>Plan a thin first version</li>
</ul>

<h3>Visual Guide: Six stages of a complete project</h3>
<img src="/images/end.png" alt="gowsi" style="width:100%; height:auto; display:block;">


<h3>The six stages</h3>
<ol>
    <li><strong>Collect</strong> – survey, drone and existing records; check their quality.</li>
    <li><strong>Store</strong> – load the data into PostGIS with keys, SRIDs and indexes.</li>
    <li><strong>Analyse</strong> – clean, join, measure and summarise with QGIS and spatial SQL.</li>
    <li><strong>Publish</strong> – serve the layers with GeoServer as WMS and WFS.</li>
    <li><strong>Display</strong> – a web map and dashboard for users, with login and roles.</li>
    <li><strong>Maintain</strong> – backups, updates, documentation and user training.</li>
</ol>

<h3>Tools at each stage</h3>
<p>Every stage uses tools from the earlier modules.</p>
<ul>
    <li><strong>Collect and store:</strong> Survey, drone and records go into PostGIS.</li>
    <li><strong>Analyse:</strong> QGIS and spatial SQL.</li>
    <li><strong>Publish and display:</strong> GeoServer, web map and dashboard.</li>
    <li><strong>Maintain:</strong> Backups, updates and documentation.</li>
</ul>

<h3>Planning the first version</h3>
<p>A small working version teaches more than a large unfinished plan.</p>
<ul>
    <li>Pick one small area and one or two layers for the first full run.</li>
    <li>Write down what each stage produces, so the next stage knows what to expect.</li>
</ul>

<h3>Quality, documents and handover</h3>
<ul>
    <li><strong>Quality checks:</strong> Run validation checks after each stage. Errors are cheaper to fix early.</li>
    <li><strong>Documentation:</strong> Keep a README, a data dictionary and a change log as you build. Others can then use and maintain the system.</li>
    <li><strong>Training and support:</strong> Train the users and agree who looks after backups and updates. A system without owners soon decays.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Finish one thin slice end-to-end first, then widen it.</p>
</div>
HTML;
echo $topic_16_16;
?>