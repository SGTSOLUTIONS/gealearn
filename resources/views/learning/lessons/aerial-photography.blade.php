<?php
// Topic 6.3: Aerial Photography
$topic_6_3 = <<<'HTML'
<p>
    Aerial photography takes photographs of the ground from an aircraft. Overlapping photos can be used for mapping, interpretation and 3D measurement.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Describe aerial photography</li>
    <li>Tell vertical from oblique photos</li>
    <li>Explain forward and side overlap</li>
    <li>Explain a stereo pair</li>
</ul>

<h3>Visual Guide: Aerial Survey &amp; Stereo Capture</h3>
<div style="display: flex; justify-content: space-between; align-items: stretch; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="width: 22%; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Flight Lines</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Aircraft flies parallel strips with 30% side overlap</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 22%; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Stereo Pairs</div>
        <div style="padding: 6px; background: #fff; flex: 1;">60% forward overlap captures features from two angles</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 22%; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Orthorectify</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Removes camera tilt and terrain displacement</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 22%; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">4 True Orthophoto</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Uniform map scale ready for accurate GIS measurement</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Strip planning &rarr; Overlapping capture &rarr; Geometric correction &rarr; Map-grade mosaic &rarr;
</div>

<div style="display: flex; justify-content: space-around; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Vertical (Straight Down &ndash; Mapping)</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Oblique (Tilted &ndash; Building Sides)</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Scale = Focal Length / Height</div>
</div>

<h3>Overlap and stereo pairs</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Item</th>
            <th style="padding:10px; text-align:left;">Typical value</th>
            <th style="padding:10px; text-align:left;">Purpose</th>
        </tr>
        <tr><td style="padding:10px;">Forward overlap</td><td style="padding:10px;">60%</td><td style="padding:10px;">Complete coverage and stereo pairs</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Side overlap</td><td style="padding:10px;">30%</td><td style="padding:10px;">No gaps between flight lines</td></tr>
        <tr><td style="padding:10px;">Stereo pair</td><td style="padding:10px;">Two overlapping photos</td><td style="padding:10px;">Measure height and build 3D models</td></tr>
    </table>
</div>

<h3>Scale, orthophotos and sensors</h3>
<ul>
    <li>Photo scale &ndash; focal length divided by flying height above ground; a lower flight gives a larger scale.</li>
    <li>Orthophoto &ndash; a photo corrected for tilt and terrain, so it has a uniform scale and can be used like a map.</li>
    <li>Film and sensors &ndash; panchromatic (black and white), natural colour and colour infrared; most cameras are digital today.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Photos are not maps until they are orthorectified: distances measured on raw photos are unreliable.</p>
</div>
HTML;

echo $topic_6_3;
?>