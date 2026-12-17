<?php
// Topic 6.6: Satellite Image Types
$topic_6_6 = <<<'HTML'
<p>
    Satellite images come in several types, depending on the sensor: panchromatic, multispectral, hyperspectral, radar and thermal.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the five image types</li>
    <li>Know an example sensor for each</li>
    <li>Choose a type for a task</li>
    <li>Know when radar helps</li>
</ul>

<h3>Visual Guide: Five Satellite Image Types</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Panchromatic</div>
        <div class="gx-body">1 broad band, grey tones, sharpest spatial detail</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Multispectral</div>
        <div class="gx-body">4&ndash;13 bands across visible &amp; IR (e.g., Sentinel-2)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Hyperspectral</div>
        <div class="gx-body">100s of narrow continuous bands (e.g., EnMAP)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Radar (SAR)</div>
        <div class="gx-body">Microwaves; penetrates clouds &amp; works at night</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Thermal</div>
        <div class="gx-body">Measures emitted heat, fires &amp; urban warmth</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Fine detail &rarr; Land mapping &rarr; Material ID &rarr; All-weather SAR &rarr; Heat detection &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">Landsat Pan / TIRS</div>
    <div class="gx-chip">Sentinel-1 (SAR)</div>
    <div class="gx-chip">Sentinel-2 (Multispectral)</div>
    <div class="gx-chip">Pan-Sharpening Merge</div>
</div>

<h3>Choosing a type</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Need</th>
            <th style="padding:10px; text-align:left;">Use</th>
        </tr>
        <tr><td style="padding:10px;">Finest detail</td><td style="padding:10px;">Panchromatic</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">General land mapping</td><td style="padding:10px;">Multispectral</td></tr>
        <tr><td style="padding:10px;">Materials and minerals</td><td style="padding:10px;">Hyperspectral</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Cloud or night</td><td style="padding:10px;">Radar (SAR)</td></tr>
        <tr><td style="padding:10px;">Heat and fires</td><td style="padding:10px;">Thermal</td></tr>
    </table>
</div>

<h3>Radar, thermal and pan-sharpening</h3>
<ul>
    <li>Radar (SAR) &ndash; an active sensor sending microwaves; it works through cloud and at night (e.g. Sentinel-1).</li>
    <li>Thermal &ndash; records heat (thermal infrared) for surface temperature and fires.</li>
    <li>Pan-sharpening &ndash; merges a sharp panchromatic band with colour bands to get a sharper colour image.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use radar when clouds block optical imagery, for example during monsoon floods.</p>
</div>
HTML;

echo $topic_6_6;
?>