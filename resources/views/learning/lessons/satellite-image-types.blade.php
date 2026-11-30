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
<div style="display: flex; justify-content: space-between; align-items: stretch; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="width: 18%; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Panchromatic</div>
        <div style="padding: 6px; background: #fff; flex: 1;">1 broad band, grey tones, sharpest spatial detail</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Multispectral</div>
        <div style="padding: 6px; background: #fff; flex: 1;">4&ndash;13 bands across visible &amp; IR (e.g., Sentinel-2)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Hyperspectral</div>
        <div style="padding: 6px; background: #fff; flex: 1;">100s of narrow continuous bands (e.g., EnMAP)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Radar (SAR)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Microwaves; penetrates clouds &amp; works at night</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 Thermal</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Measures emitted heat, fires &amp; urban warmth</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Fine detail &rarr; Land mapping &rarr; Material ID &rarr; All-weather SAR &rarr; Heat detection &rarr;
</div>

<div style="display: flex; justify-content: space-around; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Landsat Pan / TIRS</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Sentinel-1 (SAR)</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Sentinel-2 (Multispectral)</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Pan-Sharpening Merge</div>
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