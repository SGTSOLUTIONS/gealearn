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
<div style="display: flex; justify-content: space-between; align-items: stretch; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="width: 22%; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Capture Bands</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Record visible (B2&ndash;B4), NIR (B5) &amp; SWIR (B6&ndash;B7)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 22%; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 True Colour</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Map Red-Green-Blue (4-3-2) to RGB channels</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 22%; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 False Colour</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Map NIR-Red-Green (5-4-3); healthy plants glow red</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 22%; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">4 QGIS Display</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Properties &rarr; Symbology &rarr; Multiband color</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Spectral signature pattern across wavelengths &rarr; Channel assignment &rarr; Visual interpretation &rarr;
</div>

<div style="display: flex; justify-content: space-around; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Vegetation: High NIR, Low Red</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Soil: Rises at Longer Wavelengths</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Water: Dark / Very Low NIR</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Sentinel-2: 4-3-2 / 8-4-3</div>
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