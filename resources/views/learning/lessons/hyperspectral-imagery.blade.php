<?php
// Topic 6.8: Hyperspectral Imagery
$topic_6_8 = <<<'HTML'
<p>
    Hyperspectral imagery records hundreds of narrow, continuous bands, giving a detailed spectrum for every pixel.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Describe hyperspectral imagery</li>
    <li>Compare it with multispectral</li>
    <li>Explain a data cube</li>
    <li>Name uses and challenges</li>
</ul>

<h3>Visual Guide: Hyperspectral Data Cube &amp; Processing Flow</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Data Cube</div>
        <div class="gx-body">3D stack of X, Y space plus narrow wavelength bands</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Fine Spectrum</div>
        <div class="gx-body">Continuous curve detects subtle absorption features</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Band Reduction</div>
        <div class="gx-body">Use PCA or band selection to cut redundancy</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Material Map</div>
        <div class="gx-body">Identify minerals, plant stress &amp; water quality</div>
    </div>
</div>

<div class="gx-caption">
    &larr; High spectral detail &rarr; Redundant adjacent bands &rarr; Dimensionality reduction &rarr; Targeted classification &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">Sensors: AVIRIS, EnMAP, PRISMA</div>
    <div class="gx-chip">No Wavelength Gaps</div>
    <div class="gx-chip">Large File Sizes &amp; Cost</div>
</div>

<h3>Multispectral and hyperspectral</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Multispectral</th>
            <th style="padding:10px; text-align:left;">Hyperspectral</th>
        </tr>
        <tr><td style="padding:10px;">A few wide bands with gaps between them.</td><td style="padding:10px;">Hundreds of narrow, continuous bands.</td></tr>
    </table>
</div>

<h3>Data, sensors and uses</h3>
<ul>
    <li>Data cube &ndash; x, y and wavelength.</li>
    <li>Sensors &ndash; AVIRIS (airborne), EnMAP and PRISMA (satellite), drone sensors.</li>
    <li>Uses &ndash; mineral mapping, plant stress, water quality.</li>
    <li>Challenges &ndash; very large files, high cost, correlated neighbouring bands.</li>
    <li>Why processing is hard &ndash; neighbouring bands are highly correlated, so much of the data is redundant; reduce bands first before classifying.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Reduce the number of bands first (for example with PCA) before classifying; neighbouring bands carry much the same information.</p>
</div>
HTML;

echo $topic_6_8;
    
?>