<?php
// Topic 7.19: Advanced Cartography
$topic_7_19 = <<<'HTML'
<p>
    Advanced cartography combines visual hierarchy, accessible color ramps, clear typography, and balanced layout to communicate maps effectively.
    Thoughtful classification and disciplined map elements ensure readers grasp the primary message without clutter.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Choose a colour scheme</li>
    <li>Choose a map type for the data</li>
    <li>Build a visual hierarchy</li>
    <li>Make maps accessible</li>
</ul>
<h3>Visual Guide: Pillars of Effective Map Design</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Color Ramp</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Sequential, diverging, qualitative</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Map Type</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Choropleth, prop symbol, dot, heat</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Hierarchy</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Strong key data; quiet base</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Accessibility</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Color-safe ramps &amp; clear text</div>
    </div>
</div>

<div style="margin: 15px 0; padding: 10px 14px; background: #f4f7fa; border-left: 4px solid #04AA6D; border-radius: 4px; font-family: monospace; font-size: 13px;">
    Identify Data &amp; Metric &rarr; Pick Map Type &amp; Color Ramp &rarr; Build Visual Hierarchy &rarr; Check Contrast &amp; Accessibility
</div>

<h3>Colour Schemes &amp; Map Types</h3>
<p>
    Use sequential schemes for low-to-high values, diverging for values around a midpoint, and qualitative for unordered categories.
    Shade choropleths by rates or density—not raw counts—and use proportional symbols for counts or magnitudes.
</p>

<h3>Hierarchy &amp; Accessibility</h3>
<p>
    Build visual hierarchy so key data stands out through contrast, size, and placement while background layers stay quiet.
    Choose color-blind-safe palettes (such as ColorBrewer), strong contrast, and readable fonts for accessibility.
</p>



<h3>Map types at a glance</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Map Type</th>
            <th style="padding:10px; text-align:left;">Shows</th>
        </tr>
        <tr><td style="padding:10px;">Choropleth</td><td style="padding:10px;">Areas shaded by a rate or density value, not by raw counts</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Proportional symbols</td><td style="padding:10px;">Symbol size shows a count or magnitude</td></tr>
        <tr><td style="padding:10px;">Dot density / Heat map</td><td style="padding:10px;">One dot equals a quantity; heat map shows point concentration</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Show rates or density on choropleths; use proportional symbols for raw counts.</p>
</div>
HTML;

echo $topic_7_19;
?>