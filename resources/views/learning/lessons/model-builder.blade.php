<?php
// Topic: Model Builder
$topic_model_builder = <<<'HTML'
<p>
    Model Builder visually links GIS inputs, processing algorithms, and outputs into a connected flow diagram. It lets you chain multi-step spatial operations without writing code and run them as a single reusable tool. Clear node labels, intermediate cleanup, and exposed parameters keep complex models readable.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Connect inputs, algorithms, and outputs in a visual GIS model</li>
    <li>Configure model parameters, preconditions, and intermediate outputs</li>
    <li>Debug failing steps and share a clean, reusable model</li>
</ul>

<h3>Visual Guide: Anatomy of a Visual GIS Model</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Inputs</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Layers, tables, numbers &amp; strings</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Algorithms</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Reproject, clip, buffer, join, calc</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Flow &amp; Params</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Expose user prompts &amp; order</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Final Outputs</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Mark only key deliverables as output</div>
    </div>
</div>

<h3>Model design checklist</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Element</th>
            <th style="padding:10px; text-align:left;">Good Model Habit</th>
            <th style="padding:10px; text-align:left;">Common Mistake</th>
        </tr>
        <tr><td style="padding:10px;">Node Naming</td><td style="padding:10px;">Rename steps to describe what each stage produces</td><td style="padding:10px;">Leaving dozens of generic "Clipped" or "Output" names</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Outputs</td><td style="padding:10px;">Flag only final layers/tables as model outputs</td><td style="padding:10px;">Saving every temporary step to disk by default</td></tr>
        <tr><td style="padding:10px;">Parameters</td><td style="padding:10px;">Expose inputs and key thresholds as parameters</td><td style="padding:10px;">Burying changeable values deep inside tool dialogs</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Group related steps into sub-models or clearly labeled sections so teammates can follow the data flow at a glance.</p>
</div>
HTML;

echo $topic_model_builder;
?>