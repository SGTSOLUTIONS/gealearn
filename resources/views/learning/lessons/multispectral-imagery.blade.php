<?php
// Topic 6.7: Multispectral Imagery
$topic_6_7 = <<<'HTML'
<p>
    Multispectral imagery records several wide bands across visible and infrared light. Different surfaces reflect each band differently, which is how they are told apart.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the Landsat 8/9 bands</li>
    <li>Explain spectral signatures</li>
    <li>Make true- and false-colour composites</li>
    <li>Build a composite in QGIS</li>
</ul>

<h3>Visual Guide: Band Composites &amp; Surface Reflectance</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Capture Bands</div>
        <div class="gx-body">Record visible (B2&ndash;B4), NIR (B5) &amp; SWIR (B6&ndash;B7)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 True Colour</div>
        <div class="gx-body">Map Red-Green-Blue (4-3-2) to RGB channels</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 False Colour</div>
        <div class="gx-body">Map NIR-Red-Green (5-4-3); healthy plants glow red</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 QGIS Display</div>
        <div class="gx-body">Properties &rarr; Symbology &rarr; Multiband color</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Spectral signature pattern across wavelengths &rarr; Channel assignment &rarr; Visual interpretation &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">Vegetation: High NIR, Low Red</div>
    <div class="gx-chip">Soil: Rises at Longer Wavelengths</div>
    <div class="gx-chip">Water: Dark / Very Low NIR</div>
    <div class="gx-chip">Sentinel-2: 4-3-2 / 8-4-3</div>
</div>

<h3>Landsat 8/9 bands</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Band</th>
            <th style="padding:10px; text-align:left;">Light</th>
            <th style="padding:10px; text-align:left;">Landsat 8 number</th>
        </tr>
        <tr><td style="padding:10px;">Blue</td><td style="padding:10px;">Visible</td><td style="padding:10px;">2</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Green</td><td style="padding:10px;">Visible</td><td style="padding:10px;">3</td></tr>
        <tr><td style="padding:10px;">Red</td><td style="padding:10px;">Visible</td><td style="padding:10px;">4</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">NIR</td><td style="padding:10px;">Near infrared</td><td style="padding:10px;">5</td></tr>
        <tr><td style="padding:10px;">SWIR 1</td><td style="padding:10px;">Shortwave infrared</td><td style="padding:10px;">6</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">SWIR 2</td><td style="padding:10px;">Shortwave infrared</td><td style="padding:10px;">7</td></tr>
    </table>
</div>

<h3>Composites and spectral signatures</h3>
<ul>
    <li>True-colour &ndash; red, green and blue bands shown as red, green and blue (Landsat 8: bands 4-3-2).</li>
    <li>False-colour &ndash; NIR, red and green shown as red, green and blue (Landsat 8: 5-4-3); healthy vegetation looks bright red.</li>
    <li>Spectral signature &ndash; the pattern of reflectance across bands for a surface type.</li>
    <li>In QGIS &ndash; Layer Properties &rarr; Symbology &rarr; Multiband color, then pick a band for each channel.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Learn the band numbers of your sensor: Sentinel-2 uses 4-3-2 for true colour and 8-4-3 for false colour.</p>
</div>
HTML;

echo $topic_6_7;
?>