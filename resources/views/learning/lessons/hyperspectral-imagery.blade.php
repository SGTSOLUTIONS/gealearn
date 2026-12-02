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
<div style="display: flex; justify-content: space-between; align-items: stretch; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="width: 22%; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Data Cube</div>
        <div style="padding: 6px; background: #fff; flex: 1;">3D stack of X, Y space plus narrow wavelength bands</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 22%; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Fine Spectrum</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Continuous curve detects subtle absorption features</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 22%; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Band Reduction</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Use PCA or band selection to cut redundancy</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 22%; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Material Map</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Identify minerals, plant stress &amp; water quality</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; High spectral detail &rarr; Redundant adjacent bands &rarr; Dimensionality reduction &rarr; Targeted classification &rarr;
</div>

<div style="display: flex; justify-content: space-around; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Sensors: AVIRIS, EnMAP, PRISMA</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">No Wavelength Gaps</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Large File Sizes &amp; Cost</div>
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